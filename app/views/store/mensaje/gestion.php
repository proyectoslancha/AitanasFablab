<style>
    /* Admin Design System Overrides for Messaging */
    .msg-sidebar .nav-link { 
        color: #64748b; 
        transition: all 0.2s ease;
        border-radius: 10px;
    }
    .msg-sidebar .nav-link:hover { 
        background-color: #f8fafc; 
        color: #0f172a;
    }
    .msg-sidebar .nav-link.active { 
        background-color: rgba(37,99,235,0.08); 
        color: #2563eb; 
        font-weight: 700; 
    }
    
    .msg-list-item { 
        cursor: pointer; 
        border-bottom: 1px solid #f1f5f9; 
        padding: 1rem; 
        transition: all 0.2s ease; 
        background-color: #fff;
    }
    .msg-list-item:hover { 
        background-color: #f8fafc; 
    }
    .msg-list-item.unread { 
        background-color: #fff; 
        border-left: 4px solid #2563eb;
    }
    .msg-list-item.read { 
        border-left: 4px solid transparent;
        opacity: 0.85;
    }
    .msg-list-item.selected { 
        background-color: #f1f5f9; 
        border-left-color: #2563eb;
    }

    .msg-avatar {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 1.1rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .chat-bubble {
        max-width: 85%;
        min-width: 150px;
        padding: 0.85rem 1.1rem;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        position: relative;
    }
    .chat-bubble.mine {
        background-color: rgba(37, 99, 235, 0.08);
        border: 1px solid rgba(37, 99, 235, 0.15);
        border-bottom-right-radius: 4px;
    }
    .chat-bubble.theirs {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 4px;
    }
</style>

<div class="admin-page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="bi bi-chat-dots text-primary me-2"></i>Mensajería B2B</h2>
        <p>Bandeja de entrada y gestión de consultas de clientes.</p>
    </div>
    <button class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm" onclick="openComposeModal()">
        <i class="bi bi-pencil-fill me-2"></i> Nuevo Mensaje
    </button>
</div>

<div class="row g-4" style="height: calc(100vh - 200px); min-height: 600px;">
    <!-- Sidebar -->
    <div class="col-lg-3">
        <div class="admin-card card h-100 p-3">
            <h6 class="fw-bold text-uppercase text-muted small mb-3 tracking-wider ps-2">Bandejas</h6>
            <nav class="nav flex-column msg-sidebar gap-2">
                <a class="nav-link active px-3 py-2 d-flex align-items-center" href="#" onclick="loadMessages('inbox'); setActive(this)">
                    <i class="bi bi-inbox-fill me-3 fs-5"></i> Pendientes
                </a>
                <a class="nav-link px-3 py-2 d-flex align-items-center" href="#" onclick="loadMessages('trash'); setActive(this)">
                    <i class="bi bi-archive-fill me-3 fs-5"></i> Resueltos / Archivados
                </a>
            </nav>
        </div>
    </div>

    <!-- Mails List -->
    <div class="col-lg-4">
        <div class="admin-card card h-100 d-flex flex-column overflow-hidden">
            <!-- Search Bar -->
            <div class="p-3 border-bottom bg-light">
                <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                    <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-white border-0 shadow-none" placeholder="Buscar cliente o asunto..." onkeyup="searchMessages(this.value)">
                </div>
            </div>
            <!-- Dynamic List -->
            <div id="message-list" class="overflow-auto flex-grow-1 bg-white">
                <div class="text-center mt-5 text-muted"> <div class="spinner-border text-primary" role="status"></div> Cargando... </div>
            </div>
        </div>
    </div>

    <!-- Mail Viewer -->
    <div class="col-lg-5">
        <div class="admin-card card h-100 d-flex flex-column overflow-hidden" id="message-viewer">
            
            <div class="m-auto text-muted text-center" id="empty-state">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                    <i class="bi bi-chat-text text-secondary" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold text-dark">Sin selección</h5>
                <p class="mt-2 text-muted small">Selecciona una conversación <br> para leer los mensajes.</p>
            </div>

            <div id="message-detail" class="d-none h-100 d-flex flex-column">
                <!-- Content Header -->
                <div class="p-4 border-bottom bg-white z-1 shadow-sm position-relative">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <div>
                            <h5 id="msg-sender-name" class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">Usuario</h5>
                            <span id="msg-subject" class="text-muted small">Asunto</span>
                        </div>
                        <button class="btn btn-light border btn-action" onclick="archiveMessage()" title="Archivar/Marcar Resuelto">
                            <i class="bi bi-archive text-secondary"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Chat Thread -->
                <div id="thread-container" class="overflow-auto flex-grow-1 p-4" style="background-color: #f8fafc; background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23d1d5db\' fill-opacity=\'0.15\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
                    <!-- Messages will appear here -->
                </div>

                <!-- Reply Box -->
                <div class="p-3 bg-white border-top">
                    <div class="position-relative">
                        <textarea class="form-control admin-form-control pe-5" id="reply-text" rows="2" placeholder="Escribe tu respuesta aquí..." style="resize: none;"></textarea>
                        <button class="btn btn-primary btn-action position-absolute text-white" 
                                id="btn-reply" onclick="sendReply()" 
                                style="bottom: 8px; right: 8px; width: 40px; height: 40px; border-radius: 10px;">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Compose Modal -->
<div class="modal fade" id="composeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Nuevo Mensaje</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="composeForm">
            <div class="mb-3">
                <label class="form-label">Destinatario (Usuario)</label>
                <select class="form-select" id="compose-user" required>
                    <option value="">Cargando usuarios...</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Asunto</label>
                <input type="text" class="form-control" id="compose-subject" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mensaje</label>
                <textarea class="form-control" id="compose-body" rows="4" required></textarea>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="sendNewMessage()" id="btn-send-new">
            <i class="bi bi-send"></i> Enviar
        </button>
      </div>
    </div>
  </div>
</div>

<script>
    let currentFilter = 'inbox';
    let currentMessages = [];
    let selectedMessage = null;

    document.addEventListener('DOMContentLoaded', () => {
        loadMessages('inbox');
    });

    function setActive(el) {
        document.querySelectorAll('.msg-sidebar .nav-link').forEach(l => l.classList.remove('active'));
        el.classList.add('active');
        document.getElementById('message-detail').classList.add('d-none');
        document.getElementById('empty-state').classList.remove('d-none');
        
        // Remove selection from list
        document.querySelectorAll('.msg-list-item').forEach(item => item.classList.remove('selected'));
        selectedMessage = null;
    }

    async function loadMessages(filter) {
        currentFilter = filter;
        const listEl = document.getElementById('message-list');
        listEl.innerHTML = '<div class="text-center mt-5 text-muted"><div class="spinner-border text-primary" role="status"></div></div>';
        
        try {
            const res = await fetch(`<?=base_url?>mensaje/apiGetMessages?filter=${filter}`);
            const data = await res.json();
            currentMessages = data;
            renderList(data);
        } catch(e) {
            console.error(e);
            listEl.innerHTML = '<div class="text-center mt-5 text-danger">Error al cargar mensajes</div>';
        }
    }
    
    function searchMessages(query){
        if(query.length === 0) return loadMessages(currentFilter);
        
        // Local search or server search. Let's do server search if > 2 chars
        if(query.length > 2){
            fetch(`<?=base_url?>mensaje/apiGetMessages?q=${query}`)
                .then(res => res.json())
                .then(data => {
                    currentMessages = data;
                    renderList(data);
                });
        }
    }

    function renderList(messages) {
        const listEl = document.getElementById('message-list');
        listEl.innerHTML = '';
        
        if(messages.length === 0){
             listEl.innerHTML = '<div class="text-center mt-5 text-muted"><i class="bi bi-chat-square display-5 d-block mb-3 opacity-25"></i>No hay conversaciones</div>';
             return;
        }

        messages.forEach(msg => {
            const div = document.createElement('div');
            const isRead = msg.estado === 'leido';
            const isSelected = selectedMessage && selectedMessage.id === msg.id;
            
            div.className = `msg-list-item ${isRead ? 'read' : 'unread'} ${isSelected ? 'selected' : ''} d-flex align-items-center`;
            div.onclick = () => selectMessage(msg);
            
            const safeName = msg.nombre || 'Usuario';
            const initials = safeName.split(' ').map(n=>n[0]).join('').substring(0,2).toUpperCase();
            
            div.innerHTML = `
                <div class="msg-avatar text-white flex-shrink-0" style="background: ${isRead ? '#94a3b8' : 'linear-gradient(135deg, #2563eb, #0ea5e9)'};">
                    ${initials}
                </div>
                <div class="flex-grow-1 overflow-hidden ms-3">
                    <div class="d-flex justify-content-between align-items-baseline mb-1">
                        <span class="fw-bold text-truncate ${isRead ? 'text-dark' : 'text-primary'}" style="max-width: 65%; font-size: 0.95rem;">${safeName}</span>
                        <small class="${isRead ? 'text-muted' : 'text-primary fw-bold'}" style="font-size: 0.75rem;">${formatDate(msg.created_at)}</small>
                    </div>
                    <div class="text-truncate small fw-bold text-dark mb-1" style="font-size: 0.82rem;">${msg.asunto}</div>
                    <div class="text-truncate text-muted" style="font-size: 0.8rem;"><i class="bi ${isRead ? 'bi-check2-all text-info' : 'bi-circle-fill text-primary'} me-1" style="font-size:0.5rem;"></i>${msg.mensaje || ''}</div>
                </div>
            `;
            listEl.appendChild(div);
        });
    }

    function selectMessage(msg) {
        selectedMessage = msg;
        
        // Render Detail
        document.getElementById('empty-state').classList.add('d-none');
        document.getElementById('message-detail').classList.remove('d-none');
        
        const safeName = msg.nombre || 'Usuario';
        document.getElementById('msg-sender-name').innerHTML = '<i class="bi bi-person-fill text-primary me-2"></i>' + safeName;
        document.getElementById('msg-subject').textContent = msg.asunto;
        
        // Load Thread
        loadThread(msg.id);
        
        // Mark as read if needed
        if(msg.estado !== 'leido'){
            fetch('<?=base_url?>mensaje/apiAction', {
                method: 'POST',
                body: JSON.stringify({ action: 'markRead', id: msg.id })
            });
            // Update local UI
            msg.estado = 'leido';
            renderList(currentMessages);
        }
    }

    async function loadThread(id){
        const container = document.getElementById('thread-container');
        container.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><div class="mt-2 text-muted small">Cargando hilo...</div></div>';
        
        try {
            const res = await fetch(`<?=base_url?>mensaje/apiGetThread?id=${id}`);
            const messages = await res.json();
            renderThread(messages);
        } catch(e){
            container.innerHTML = '<div class="text-danger p-3 text-center"><i class="bi bi-exclamation-triangle mt-2 d-block"></i> Error al cargar conversación.</div>';
        }
    }

    function renderThread(messages){
        const container = document.getElementById('thread-container');
        container.innerHTML = '';

        messages.forEach(m => {
             const isMe = m.sender_type === 'admin';
             const time = new Date(m.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
             
             const div = document.createElement('div');
             div.className = `d-flex mb-3 ${isMe ? 'justify-content-end' : 'justify-content-start'}`;
             
             const bubbleClass = isMe ? 'mine' : 'theirs';
             const senderName = isMe ? 'Equipo de Soporte' : m.nombre;
             const checkIcon = isMe ? '<i class="bi bi-check2-all text-primary ms-1"></i>' : '';
             
             div.innerHTML = `
                <div class="chat-bubble ${bubbleClass}">
                    <div class="d-flex justify-content-between align-items-baseline mb-1 gap-4">
                        <span class="fw-bold small ${isMe ? 'text-primary' : 'text-dark'}">${senderName}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">${time} ${checkIcon}</small>
                    </div>
                    <p class="mb-0 text-break lh-sm" style="white-space: pre-wrap; font-size: 0.95rem; color: #1e293b;">${m.mensaje}</p>
                </div>
             `;
             container.appendChild(div);
        });
        
        // Scroll to bottom
        setTimeout(() => {
             container.scrollTop = container.scrollHeight;
        }, 100);
    }

    async function sendReply(){
        const textarea = document.getElementById('reply-text');
        const text = textarea.value.trim();
        if(!text || !selectedMessage) return;
        
        const btn = document.getElementById('btn-reply');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        
        try {
            await fetch('<?=base_url?>mensaje/apiAction', {
                method: 'POST',
                body: JSON.stringify({ 
                    action: 'reply', 
                    id: selectedMessage.id,
                    replyText: text,
                    subject: selectedMessage.asunto
                })
            });
            
            textarea.value = '';
            // Reload thread
            loadThread(selectedMessage.id);
            
        } catch(e){
            alert("Error al enviar respuesta");
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill"></i>';
        }
    }
    
    async function toggleStar(id) {
        // Optimistic UI update
        const idx = currentMessages.findIndex(m => m.id == id);
        if(idx > -1){
            currentMessages[idx].is_starred = currentMessages[idx].is_starred == 1 ? 0 : 1;
            renderList(currentMessages);
            
            if(selectedMessage && selectedMessage.id == id){
                 // update detail view star if open
                 const starIcon = document.getElementById('msg-star-detail');
                 starIcon.className = `bi bi-star${currentMessages[idx].is_starred == 1 ? '-fill active' : ''} star-icon`;
            }
        }
        
        await fetch('<?=base_url?>mensaje/apiAction', {
            method: 'POST',
            body: JSON.stringify({ action: 'toggleStar', id: id })
        });
        
        // Refresh specific list if we are in 'starred' view
        if(currentFilter === 'starred') loadMessages('starred');
    }
    
    function toggleStarCurrent(){
        if(selectedMessage) toggleStar(selectedMessage.id);
    }

    async function archiveMessage() {
        if(!selectedMessage) return;
        if(confirm('¿Archivar esta conversación como resuelta?')){
             await fetch('<?=base_url?>mensaje/apiAction', {
                method: 'POST',
                body: JSON.stringify({ action: 'delete', id: selectedMessage.id })
            });
            // Remove from list
            currentMessages = currentMessages.filter(m => m.id != selectedMessage.id);
            renderList(currentMessages);
            // Hide detail
            document.getElementById('message-detail').classList.add('d-none');
            document.getElementById('empty-state').classList.remove('d-none');
        }
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString();
    }
    
    function resetView(){
        selectedMessage = null;
        document.getElementById('message-detail').classList.add('d-none');
        document.getElementById('empty-state').classList.remove('d-none');
    }

    // Modal Logic
    let composeModal;
    async function openComposeModal(){
        if(!composeModal) composeModal = new bootstrap.Modal(document.getElementById('composeModal'));
        composeModal.show();
        
        // Load users if empty
        const select = document.getElementById('compose-user');
        if(select.options.length <= 1){
            try {
                const res = await fetch('<?=base_url?>mensaje/apiGetUsers');
                const users = await res.json();
                select.innerHTML = '<option value="">Selecciona un usuario...</option>';
                users.forEach(u => {
                    select.innerHTML += `<option value="${u.id}">${u.nombre} ${u.apellidos} (${u.email})</option>`;
                });
            } catch(e) {
                select.innerHTML = '<option value="">Error cargando usuarios</option>';
            }
        }
    }

    async function sendNewMessage(){
        const userId = document.getElementById('compose-user').value;
        const subject = document.getElementById('compose-subject').value.trim();
        const body = document.getElementById('compose-body').value.trim();
        
        if(!userId || !subject || !body) { alert("Completa todos los campos"); return; }
        
        const btn = document.getElementById('btn-send-new');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>...';
        btn.disabled = true;
        
        try {
            await fetch('<?=base_url?>mensaje/apiAction', {
                method: 'POST',
                body: JSON.stringify({ 
                    action: 'compose', 
                    userId: userId,
                    subject: subject,
                    body: body
                })
            });
            
            // Clean up
            document.getElementById('composeForm').reset();
            composeModal.hide();
            loadMessages('inbox'); // Refresh list
            
        } catch(e) {
            alert('Error al enviar el mensaje');
        } finally {
            btn.innerHTML = '<i class="bi bi-send"></i> Enviar';
            btn.disabled = false;
        }
    }

    async function toggleRead(){
        if(!selectedMessage) return;
        
        await fetch('<?=base_url?>mensaje/apiAction', {
            method: 'POST',
            body: JSON.stringify({ action: 'toggleRead', id: selectedMessage.id })
        });
        
        // Update local state
        const idx = currentMessages.findIndex(m => m.id == selectedMessage.id);
        if(idx > -1){
            currentMessages[idx].estado = currentMessages[idx].estado === 'leido' ? 'no_leido' : 'leido';
            renderList(currentMessages);
        }
        
        // Go back to list view / clear detail
        resetView();
    }
</script>
