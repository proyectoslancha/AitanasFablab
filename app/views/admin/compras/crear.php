<?php 
$page_title = "Registrar Compra - Aitanas Fablab";
require_once '../app/views/admin/layout/admin_header.php'; 
?>
<style>
    /* Ajuste para el autocompletado que no se oculte detrás de otros elementos */
    #resultados { max-height: 250px; overflow-y: auto; position: absolute; z-index: 1000; width: calc(100% - 2rem); left: 1rem; border: 1px solid #e2e8f0; background-color: white; box-shadow: 0 8px 24px rgba(0,0,0,0.12); border-radius: 12px; }
    .list-group-item { border: none; border-bottom: 1px solid #f1f5f9; padding: 0.75rem 1.25rem; transition: background 0.1s; cursor: pointer; text-align: left; width: 100%; background: none; }
    .list-group-item:hover { background-color: #f8fafc; }
</style>

<div class="admin-page-header">
    <h2><i class="bi bi-cart-plus-fill text-primary me-2"></i>Ingreso de Mercadería (Compras)</h2>
    <p>Registra compras a proveedores para alimentar el stock e historial de costos.</p>
</div>

<div class="row g-4">
    <!-- LEFT COLUMN -->
    <div class="col-lg-8">
        
        <!-- Proveedor / Comprobante -->
        <div class="admin-card card mb-4">
            <div class="card-header-bar"><i class="bi bi-file-earmark-text"></i> Datos de la Factura</div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="admin-form-label">PROVEEDOR <span class="text-danger">*</span></label>
                        <select id="proveedor_id" class="form-select admin-form-control">
                            <?php if(isset($proveedores)): foreach($proveedores as $prov): ?>
                                <option value="<?= $prov['id'] ?>"><?= htmlspecialchars($prov['razon_social']) ?> (RUC: <?= htmlspecialchars($prov['ruc']) ?>)</option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="admin-form-label">NRO. COMPROBANTE <span class="text-danger">*</span></label>
                        <input type="text" id="comprobante" class="form-control admin-form-control fw-bold" placeholder="Ej: F001-4568">
                    </div>
                </div>
            </div>
        </div>

        <!-- Buscador de productos -->
        <div class="admin-card card mb-4">
            <div class="p-4 position-relative">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0" style="border-radius:10px 0 0 10px;"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="buscador" class="form-control admin-form-control" style="border-radius:0 10px 10px 0; border-left:0;" placeholder="Buscar producto por nombre o código para agregar a la compra..." autocomplete="off">
                </div>
                <div id="resultados" class="mt-2" style="display:none;"></div>
            </div>
        </div>

        <!-- Tabla carrito -->
        <div class="admin-card card">
            <div class="card-header-bar"><i class="bi bi-box-seam"></i> Detalle de Productos a Ingresar</div>
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Producto</th>
                            <th style="width:15%">Cant.</th>
                            <th style="width:22%">Costo Unit. (S/)</th>
                            <th style="width:20%" class="text-end">Subtotal</th>
                            <th style="width:5%"></th>
                        </tr>
                    </thead>
                    <tbody id="carritoBody"></tbody>
                </table>
            </div>
            <div id="emptyCart" class="text-center p-5 text-muted">
                <i class="bi bi-basket fs-1 d-block mb-2 opacity-50"></i>
                <h6 class="fw-bold">Agrega productos a la compra</h6>
                <p class="small mb-0">Usa el buscador arriba para encontrar los productos.</p>
            </div>
        </div>

    </div>

    <!-- RIGHT COLUMN -->
    <div class="col-lg-4">
        <div class="admin-card card sticky-top" style="top: 24px; z-index: 1;">
            <div class="card-header-bar bg-light rounded-top-4 border-0 text-dark"><i class="bi bi-calculator"></i> Resumen de Compra</div>
            <div class="card-body text-center p-4 pt-5 pb-5">
                <h6 class="text-uppercase text-muted fw-bold tracking-wider mb-2" style="font-size:.8rem;">Total a Pagar</h6>
                <h1 class="fw-bold text-primary mb-4" style="font-size:2.8rem; letter-spacing:-1px;">S/ <span id="totalCompra">0.00</span></h1>
                
                <div class="d-grid gap-3 mt-5">
                    <button class="btn btn-success rounded-pill btn-lg fw-bold shadow-sm" onclick="guardarCompra()">
                        <i class="bi bi-check-lg me-2"></i>GUARDAR INGRESO
                    </button>
                    <a href="<?= BASE_URL ?>/producto/index" class="btn btn-light rounded-pill fw-bold border">
                        Cancelar
                    </a>
                </div>
            </div>
            <div class="card-footer bg-light border-0 text-muted small text-center rounded-bottom-4 p-3 border-top">
                <i class="bi bi-info-circle me-1"></i>Esto aumentará el stock físico y actualizará el precio de costo del catálogo.
            </div>
        </div>
    </div>

</div>


<script>
const BASE_URL = '<?= BASE_URL ?>';
const buscador = document.getElementById('buscador');
const resultados = document.getElementById('resultados');
const carritoBody = document.getElementById('carritoBody');
const totalSpan = document.getElementById('totalCompra');
const emptyCart = document.getElementById('emptyCart');

let carrito = [];
let timeoutBusqueda = null;

buscador.addEventListener('keyup', function() {
    clearTimeout(timeoutBusqueda);
    const termino = this.value.trim();
    
    if(termino.length > 2) {
        timeoutBusqueda = setTimeout(() => {
            fetch(`${BASE_URL}/ventas/buscar/${termino}`)
                .then(r => r.json())
                .then(data => {
                    resultados.innerHTML = '';
                    resultados.style.display = 'block';
                    if (data.length === 0) {
                        resultados.innerHTML = '<div class="list-group-item text-muted small py-3">No se encontraron productos coincidentes.</div>';
                    } else {
                        data.forEach(p => {
                            const btn = document.createElement('button');
                            btn.className = 'list-group-item';
                            btn.innerHTML = `<div class="fw-bold text-dark" style="font-size:.9rem;">${p.nombre}</div>
                                             <div class="text-muted small">${p.talla} / ${p.color} &nbsp;•&nbsp; <span class="text-primary fw-semibold">Stock actual: ${p.stock}</span></div>`;
                            btn.onclick = () => agregar(p);
                            resultados.appendChild(btn);
                        });
                    }
                });
        }, 300);
    } else { 
        resultados.style.display = 'none';
        resultados.innerHTML = ''; 
    }
});

// Ocultar resultados si hace clic fuera
document.addEventListener('click', function(e) {
    if(!buscador.contains(e.target) && !resultados.contains(e.target)) {
        resultados.style.display = 'none';
    }
});

buscador.addEventListener('focus', function() {
    if(this.value.trim().length > 2 && resultados.innerHTML !== '') {
        resultados.style.display = 'block';
    }
});

function agregar(prod) {
    resultados.style.display = 'none';
    buscador.value = '';
    
    let existe = carrito.find(i => i.variante_id === prod.variante_id);
    if(existe) {
        Swal.fire({toast:true, position:'top-end', icon:'warning', title:'Producto ya en lista. Modifica su cantidad.', showConfirmButton:false, timer:3000});
        return;
    }

    carrito.push({
        variante_id: prod.variante_id,
        nombre: prod.nombre,
        talla: prod.talla,
        color: prod.color,
        cantidad: 1,
        costo: 0.00 
    });
    renderizar();
}

function renderizar() {
    carritoBody.innerHTML = '';
    let total = 0;

    if(carrito.length > 0) {
        emptyCart.style.display = 'none';
    } else {
        emptyCart.style.display = 'block';
    }

    carrito.forEach((item, index) => {
        let subtotal = item.cantidad * item.costo;
        total += subtotal;

        carritoBody.innerHTML += `
            <tr>
                <td class="ps-4">
                    <div class="fw-bold text-dark small text-truncate" style="max-width: 280px;" title="${item.nombre}">${item.nombre}</div>
                    <span class="badge badge-inactive rounded-pill mt-1" style="font-size:0.7rem;">${item.talla} / ${item.color}</span> 
                </td>
                <td>
                    <input type="number" class="form-control admin-form-control text-center py-2 fw-bold" value="${item.cantidad}" min="1" 
                           onchange="updateItem(${index}, 'cantidad', this.value)" style="max-width:80px;">
                </td>
                <td>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 fw-bold" style="border-radius:10px 0 0 10px;">S/</span>
                        <input type="number" class="form-control admin-form-control fw-bold fs-6" style="border-radius:0 10px 10px 0;" value="${item.costo > 0 ? item.costo : ''}" min="0" step="0.01" placeholder="0.00"
                               onchange="updateItem(${index}, 'costo', this.value)">
                    </div>
                </td>
                <td class="text-end fw-bold text-dark fs-6 pe-3">S/ ${subtotal.toFixed(2)}</td>
                <td class="text-end pe-4">
                    <button class="btn btn-light border btn-action" onclick="eliminar(${index})" title="Quitar">
                        <i class="bi bi-trash text-danger"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    totalSpan.innerText = total.toFixed(2);
}

function updateItem(index, campo, valor) {
    valor = parseFloat(valor) || 0;
    if(campo === 'cantidad' && valor < 1) valor = 1;
    carrito[index][campo] = valor;
    renderizar();
}

function eliminar(index) {
    carrito.splice(index, 1);
    renderizar();
}

function guardarCompra() {
    if(carrito.length === 0) {
        Swal.fire({icon:'warning', title:'Carrito vacío', text:'Agrega al menos un producto a la compra.', confirmButtonColor:'#F59E0B'});
        return; 
    }
    
    if(carrito.some(i => i.costo <= 0)) {
        Swal.fire({icon:'warning', title:'Costos inválidos', text:'Hay productos con costo S/ 0.00. Modifica los costos unitarios reales.', confirmButtonColor:'#eab308'});
        return;
    }

    const provId = document.getElementById('proveedor_id').value;
    const comp = document.getElementById('comprobante').value.trim();
    if(!provId) { Swal.fire({icon:'warning', title:'Proveedor requerido', text:'Selecciona un proveedor válido.'}); return; }
    if(!comp) { Swal.fire({icon:'warning', title:'Comprobante requerido', text:'Ingresa el número de factura o boleta.'}); return; }

    const total = document.getElementById('totalCompra').innerText;

    const btn = document.querySelector('button.btn-success');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';

    fetch(`${BASE_URL}/compra/guardar`, {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            proveedor_id: provId,
            comprobante: comp,
            carrito: carrito,
            total: total
        })
    })
    .then(r => r.json())
    .then(data => {
        if(data.status) {
            Swal.fire({
                title: '¡Ingreso Exitoso!',
                text: 'Stock y costos actualizados correctamente en Kardex.',
                icon: 'success',
                confirmButtonColor: '#10B981',
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire('Error', data.message || 'Error al guardar.', 'error');
            btn.disabled = false; btn.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error(error);
        Swal.fire('Error', 'No se pudo procesar la solicitud con el servidor.', 'error');
        btn.disabled = false; btn.innerHTML = originalText;
    });
}
</script>

<?php require_once '../app/views/admin/layout/admin_footer.php'; ?>