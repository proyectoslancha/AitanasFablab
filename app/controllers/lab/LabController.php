<?php

class LabController {
    
    public function index(){
        $servicio = new LabServicio();
        $servicios = $servicio->getAll();

        $proyecto = new LabProyecto();
        $proyectos = $proyecto->getActive();

        require_once VIEWS_PATH . 'layout/header.php';
        require_once '../app/views/lab/index.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    // --- PUBLIC METHODS ---

    public function proyectos(){
        $proyecto = new LabProyecto();
        $proyectos = $proyecto->getActive();
        require_once VIEWS_PATH . 'layout/header.php';
        require_once '../app/views/lab/proyectos.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function reservar(){
        if(!isset($_SESSION['identity'])){
            header("Location:".base_url."storeuser/login");
            exit;
        }
        
        $servicio = new LabServicio();
        $servicios = $servicio->getAll();
        require_once VIEWS_PATH . 'layout/header.php';
        require_once '../app/views/lab/reservar.php';
        require_once VIEWS_PATH . 'layout/footer.php';
    }

    public function save_cita(){
        if(isset($_POST)){
            $usuario_id = isset($_SESSION['identity']) ? $_SESSION['identity']->id : false;
            $servicio_id = isset($_POST['servicio_id']) ? $_POST['servicio_id'] : false;
            $fecha = isset($_POST['fecha']) ? $_POST['fecha'] : false;
            $hora = isset($_POST['hora']) ? $_POST['hora'] : false;
            $notas = isset($_POST['notas']) ? $_POST['notas'] : '';

            if($usuario_id && $servicio_id && $fecha && $hora){
                $cita = new LabCita();
                $cita->setUsuarioId($usuario_id);
                $cita->setServicioId($servicio_id);
                $cita->setFechaHora($fecha . ' ' . $hora);
                $cita->setNotas($notas);
                
                $save = $cita->save();
                
                if($save){
                    $_SESSION['cita'] = "complete";
                }else{
                    $_SESSION['cita'] = "failed";
                }
            }else{
                $_SESSION['cita'] = "failed";
            }
        }
        header("Location:".base_url."lab/reservar");
    }

    // --- ADMIN METHODS ---

    public function gestion_proyectos(){
        Utils::isAdmin();
        $proyecto = new LabProyecto();
        $proyectos = $proyecto->getAll();
        require_once '../app/views/lab/admin_proyectos.php';
    }

    public function crear_proyecto(){
        Utils::isAdmin();
        require_once '../app/views/lab/crear_proyecto.php';
    }

    public function save_proyecto(){
        Utils::isAdmin();
        if(isset($_POST)){
            $titulo = isset($_POST['titulo']) ? $_POST['titulo'] : false;
            $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : false;
            $estado = isset($_POST['estado']) ? $_POST['estado'] : 'activo';
            
            if($titulo && $descripcion){
                $proyecto = new LabProyecto();
                $proyecto->setTitulo($titulo);
                $proyecto->setDescripcion($descripcion);
                $proyecto->setEstado($estado);

                // Image upload logic (simplified)
                if(isset($_FILES['imagen'])){
                    $file = $_FILES['imagen'];
                    $filename = $file['name'];
                    $mimetype = $file['type'];

                    if($mimetype == "image/jpg" || $mimetype == 'image/jpeg' || $mimetype == 'image/png' || $mimetype == 'image/gif'){
                        if(!is_dir('uploads/images')){
                            mkdir('uploads/images', 0777, true);
                        }
                        move_uploaded_file($file['tmp_name'], 'uploads/images/'.$filename);
                        $proyecto->setImagen($filename);
                    }
                }

                if(isset($_GET['id'])){
                    $proyecto->setId($_GET['id']);
                    $save = $proyecto->edit();
                }else{
                    $save = $proyecto->save();
                }
                
                if($save){
                    $_SESSION['proyecto'] = "complete";
                }else{
                    $_SESSION['proyecto'] = "failed";
                }
            }else{
                $_SESSION['proyecto'] = "failed";
            }
        }
        header("Location:".base_url."lab/gestion_proyectos");
    }

    public function borrar_proyecto(){
        Utils::isAdmin();
        if(isset($_GET['id'])){
            $id = $_GET['id'];
            $proyecto = new LabProyecto();
            $proyecto->setId($id);
            $proyecto->delete();
        }
        header("Location:".base_url."lab/gestion_proyectos");
    }

    public function gestion_citas(){
        Utils::isAdmin();
        $cita = new LabCita();
        $citas = $cita->getAll();
        require_once '../app/views/lab/admin_citas.php';
    }

    public function estado_cita(){
        Utils::isAdmin();
        if(isset($_POST['cita_id']) && isset($_POST['estado'])){
            $id = $_POST['cita_id'];
            $estado = $_POST['estado'];
            
            $cita = new LabCita();
            $cita->setId($id);
            $cita->setEstado($estado);
            $cita->edit();
        }
        header("Location:".base_url."lab/gestion_citas");
    }
}