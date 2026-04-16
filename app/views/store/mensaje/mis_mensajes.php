<div class="container py-5" style="max-width: 1100px; min-height: 75vh;">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="min-height: 600px; box-shadow: 0 10px 40px rgba(0,0,0,0.08) !important;">
        <div class="row g-0 h-100">
            
            <!-- Sidebar Lista de Mensajes -->
            <div class="col-md-4 border-end bg-white d-flex flex-column h-100">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-light">
                    <h4 class="fw-bold mb-0 text-dark tracking-tight">
                        <i class="bi bi-chat-dots text-primary me-2"></i>Inbox
                    </h4>
                    <a href="<?=base_url?>home/servicios" class="btn btn-sm btn-primary rounded-pill fw-bold shadow-sm px-3">
                        <i class="bi bi-plus-lg me-1"></i>Nuevo
                    </a>
                </div>
                <div class="list-group list-group-flush flex-grow-1 overflow-auto custom-scroll" id="thread-list" style="max-height: 600px;">
                     <!-- Threads loaded via JS -->
                     <div class="text-center p-5"><span class="spinner-border text-primary" style="width: 3rem; height: 3rem;"></span></div>
                </div>
            </div>

            <!-- Área del Chat -->
            <div class="col-md-8 d-flex flex-column bg-white h-100">
                
                <!-- Chat Header -->
                <div class="p-4 border-bottom bg-white d-flex align-items-center gap-3">
                    <div id="chat-header-avatar" class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; min-width: 48px;">
                        <i class="bi bi-chat-square-text fs-5"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <h5 class="fw-bold mb-0 text-dark text-truncate" id="msg-sender-name">Selecciona un mensaje</h5>
                        <small class="text-muted d-block text-truncate" id="thread-subject">Historial de conversaciones</small>
                    </div>
                </div>

                <!-- Empty State (No thread selected) -->
                <div id="thread-empty" class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-muted p-5" style="min-height: 500px; background-color: #f8fafc; background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23cbd5e1\' fill-opacity=\'0.25\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
                    <div class="bg-white p-4 rounded-circle shadow-sm mb-4">
                        <i class="bi bi-inbox fs-1 text-primary"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Tus Mensajes</h4>
                    <p class="text-center text-secondary mb-0">Selecciona un hilo a la izquierda para ver la conversación<br>o inicia una nueva consulta.</p>
                </div>

                <!-- Active Chat View -->
                <div id="thread-view" class="d-none flex-grow-1 d-flex flex-column position-relative" style="height: 500px;">
                    <!-- Messages scroll container -->
                    <div id="thread-messages" class="flex-grow-1 p-4 overflow-auto custom-scroll" style="background-color: #f1f5f9; background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%2394a3b8\' fill-opacity=\'0.15\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
                        <!-- Messages render here -->
                    </div>
                    
                    <!-- Chat Input -->
                    <div class="p-3 bg-white border-top">
                        <div class="input-group shadow-sm rounded-pill overflow-hidden border border-primary border-opacity-25" style="background: #f8fafc;">
                            <input type="text" class="form-control border-0 bg-transparent px-4 py-3 shadow-none" id="reply-input" placeholder="Escribe tu mensaje aquí..." onkeypress="if(event.key === 'Enter') sendReply()">
                            <button class="btn btn-primary px-4 fw-bold text-white d-flex align-items-center gap-2 transition-all hover-lift" onclick="sendReply()">
                                <span class="d-none d-sm-inline">Enviar</span> <i class="bi bi-send-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
/* Custom Scrollbar for Chat */
.custom-scroll::-webkit-scrollbar { width: 6px; }
.custom-scroll::-webkit-scrollbar-track { background: transparent; }
.custom-scroll::-webkit-scrollbar-thumb { background-color: rgba(0,0,0,0.1); border-radius: 10px; }
.custom-scroll:hover::-webkit-scrollbar-thumb { background-color: rgba(0,0,0,0.2); }
.hover-lift:hover { transform: translateY(-1px); }
</style>

<script>
    let currentThreadId = 0;

    document.addEventListener('DOMContentLoaded', loadThreads);

    async function loadThreads(){
        const list = document.getElementById('thread-list');
        try {
            const res = await fetch('<?=base_url?>storemensaje/apiGetMyThreads');
            const threads = await res.json();
            list.innerHTML = '';
            
            if(threads.length === 0){
                 list.innerHTML = `
                 <div class="text-center p-5 text-muted">
                    <i class="bi bi-chat-dots display-1 mb-3 d-block opacity-25"></i>
                    <h5>No tienes mensajes</h5>
                    <p class="small">Aquí aparecerán tus consultas y solicitudes de servicio.</p>
                    <a href="<?=base_url?>home/servicios" class="btn btn-primary rounded-pill mt-2">Ver Servicios</a>
                 </div>`;
                 return;
            }

            threads.forEach(t => {
                // Determine if thread is unread by user (simplified: if last message is admin and thread is no_leido)
                const isNew = t.estado === 'no_leido' && t.ultimo_remitente === 'admin';
                const dateObj = new Date(t.created_at);
                const timeStr = dateObj.toLocaleDateString([], {day:'2-digit', month:'short'});

                const a = document.createElement('a');
                a.className = `list-group-item list-group-item-action border-0 border-bottom p-3 ${isNew ? 'bg-light' : ''}`;
                a.style.cursor = 'pointer';
                a.onclick = () => loadThread(t.id, t.asunto);
                a.innerHTML = `
                    <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 text-truncate fw-bold ${isNew ? 'text-primary' : 'text-dark'}" style="max-width:75%;">${t.asunto}</h6>
                        <small class="text-muted" style="font-size:0.75rem;">${timeStr}</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted text-truncate flex-grow-1" style="max-width:85%;">
                            <i class="bi ${isNew ? 'bi-circle-fill text-primary' : 'bi-check2-all text-info'} me-1"></i>
                            ${isNew ? 'Nueva respuesta recibida' : 'Conversación activa'}
                        </small>
                    </div>
                `;
                list.appendChild(a);
            });
        } catch(e) {
            console.error(e);
            list.innerHTML = '<div class="text-danger p-3 text-center"><i class="bi bi-exclamation-triangle mb-2 d-block"></i>Error al cargar mensajes. Intenta recargar.</div>';
        }
    }

    async function loadThread(id, subject){
        currentThreadId = id;
        document.getElementById('msg-sender-name').innerHTML = '<i class="bi bi-headset me-2 text-primary"></i>Soporte Fablab';
        document.getElementById('thread-subject').textContent = subject;
        document.getElementById('thread-empty').classList.add('d-none');
        document.getElementById('thread-view').classList.remove('d-none');
        
        const container = document.getElementById('thread-messages');
        container.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div></div>';
        
        const res = await fetch(`<?=base_url?>storemensaje/apiGetThread?id=${id}`);
        const messages = await res.json();
        
        container.innerHTML = '';
        
        // WhatsApp style background
        container.style.backgroundColor = '#efeae2';
        container.style.backgroundImage = 'url("data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23d1d5db\' fill-opacity=\'0.2\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E")';

        messages.forEach(m => {
             const isMe = m.sender_type === 'user';
             const time = new Date(m.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
             
             const div = document.createElement('div');
             div.className = `d-flex mb-3 ${isMe ? 'justify-content-end' : 'justify-content-start'}`;
             
             // WhatsApp styling
             const bgClass = isMe ? 'bg-success bg-opacity-10 border-success border-opacity-25' : 'bg-white border-light';
             const textClass = isMe ? 'text-dark' : 'text-dark';
             const radiusClass = isMe ? 'rounded-4 rounded-top-right-0' : 'rounded-4 rounded-top-left-0';
             
             div.innerHTML = `
                <div class="card shadow-sm ${bgClass} ${radiusClass} border" style="max-width: 80%; min-width: 120px;">
                    <div class="card-body p-2 px-3 position-relative">
                        <div class="d-flex justify-content-between align-items-baseline mb-1 gap-3">
                            <span class="fw-bold small ${isMe ? 'text-success' : 'text-primary'}">${isMe ? 'Tú' : 'Soporte'}</span>
                        </div>
                        <p class="mb-1 text-break lh-sm ${textClass}" style="white-space: pre-wrap; font-size: 0.95rem;">${m.mensaje}</p>
                        <div class="text-end mt-1">
                            <small class="text-muted" style="font-size: 0.65rem;">${time} ${isMe ? '<i class="bi bi-check2-all text-info ms-1"></i>' : ''}</small>
                        </div>
                    </div>
                </div>
             `;
             container.appendChild(div);
        });
        container.scrollTop = container.scrollHeight;
    }

    async function sendReply(){
        const txt = document.getElementById('reply-input').value.trim();
        if(!txt || !currentThreadId) return;
        
        await fetch('<?=base_url?>storemensaje/apiReply', {
            method: 'POST',
            body: JSON.stringify({ id: currentThreadId, text: txt })
        });
        
        document.getElementById('reply-input').value = '';
        loadThread(currentThreadId, document.getElementById('thread-subject').textContent);
    }
</script>
