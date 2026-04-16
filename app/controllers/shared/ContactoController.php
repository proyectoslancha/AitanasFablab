<?php
// app/controllers/ContactoController.php

require_once 'StoreContactController.php';

class ContactoController extends StoreContactController {
    // Inherits index() and enviar() from StoreContactController
    // This allows /contacto/index and /contacto/enviar to work
}
