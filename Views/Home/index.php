<?php 
    @session_start();
    include(VIEW_PATH.'Layouts'.DIRECTORY_SEPARATOR.'head.php');
?>

<div class="container">
    <div class="home-welcome">
        <?php 
        if (isset($_SESSION['error_message'])) {
            echo "<p>{$_SESSION['error_message']}</p>";
            unset($_SESSION['error_message']); 
        }
        if (isset($_SESSION['success_message'])) {
            echo "<p>{$_SESSION['success_message']}</p>";
            unset($_SESSION['success_message']); 
        }
        ?>
    </div>
    
    <?php if ((isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) ): ?>
        <main class="mf-home">

            <!-- Banner de bienvenida -->
            <section class="mf-hero">
                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-lg-7">

                            <h1>
                                Gestiona y organiza<br>
                                tus archivos
                            </h1>

                            <p>
                                Sube, clasifica, consulta y administra tus documentos
                                de forma fácil y segura.
                            </p>

                            <div class="mf-hero-actions">
                                <a href="/documents" class="mf-btn mf-btn-primary">
                                    <i class="fa fa-upload"></i>
                                    Subir archivo
                                </a>

                                <a href="/documents" class="mf-btn mf-btn-outline">
                                    <i class="fa fa-folder-o"></i>
                                    Mis archivos
                                </a>

                                <a href="/allCategories" class="mf-btn mf-btn-outline">
                                    <i class="fa fa-clone"></i>
                                    Categorías
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-5 text-center">
                            <img src="/Assets/Images/fondo.png"
                                alt="Gestión de archivos"
                                class="mf-hero-image">
                        </div>

                    </div>
                </div>
            </section>

            <div class="container-fluid mf-dashboard">

                <!-- Indicadores -->
                <section class="row g-3 mb-4">

                    <!-- Archivos -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="mf-stat mf-stat-blue">
                            <div class="mf-stat-icon">
                                <i class="fa fa-folder-o"></i>
                            </div>
                            <div class="mf-stat-info">
                                <h3>1,248</h3>
                                <span>Archivos</span>
                            </div>
                            <i class="fa fa-file-text-o mf-stat-decoration"></i>
                        </div>
                    </div>

                    <!-- Categorías -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="mf-stat mf-stat-purple">
                            <div class="mf-stat-icon">
                                <i class="fa fa-clone"></i>
                            </div>
                            <div class="mf-stat-info">
                                <h3>18</h3>
                                <span>Categorías</span>
                            </div>
                        </div>
                    </div>

                    <!-- Usuarios -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="mf-stat mf-stat-green">
                            <div class="mf-stat-icon">
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="mf-stat-info">
                                <h3>24</h3>
                                <span>Usuarios</span>
                            </div>
                        </div>
                    </div>

                    <!-- Almacenamiento -->
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="mf-stat mf-stat-orange mf-storage">

                            <div class="mf-storage-content">
                                <div class="mf-stat-icon">
                                    <i class="fa fa-cloud"></i>
                                </div>
                                <div class="mf-stat-info">
                                    <h3>7.4 GB</h3>
                                    <span>de 50 GB (14.8%)</span>
                                </div>
                            </div>

                            <div class="mf-progress">
                                <div class="mf-progress-bar"
                                    style="width: 14.8%">
                                </div>
                            </div>

                        </div>
                    </div>

                </section>

                <!-- Paneles inferiores -->
                <section class="row g-4">

                    <!-- Archivos recientes -->
                    <div class="col-xl-7">
                        <div class="mf-panel">

                            <div class="mf-panel-header">
                                <h2>
                                    <i class="fa fa-file-text-o"></i>
                                    Archivos recientes
                                </h2>

                                <a href="/documents" class="mf-view-all">
                                    Ver todos
                                    <i class="fa fa-long-arrow-right"></i>
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table mf-table">
                                    <thead>
                                        <tr>
                                            <th>Archivo</th>
                                            <th>Categoría</th>
                                            <th>Tamaño</th>
                                            <th>Fecha</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <tr>
                                            <td>
                                                <div class="mf-file">
                                                    <div class="mf-file-icon mf-pdf">
                                                        <i class="fa fa-file-pdf-o"></i>
                                                    </div>
                                                    <span>Informe mensual.pdf</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="mf-tag mf-tag-purple">
                                                    Informes
                                                </span>
                                            </td>
                                            <td>2.4 MB</td>
                                            <td>Hoy, 09:20</td>
                                            <td>
                                                <div class="mf-file-actions">
                                                    <a href="/view/1"
                                                    target="_blank"
                                                    rel="noopener"
                                                    title="Visualizar">
                                                        <i class="fa fa-eye"></i>
                                                    </a>

                                                    <button type="button" title="Descargar">
                                                        <i class="fa fa-download"></i>
                                                    </button>

                                                    <button type="button" title="Editar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>

                                                    <button type="button" title="Eliminar">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="mf-file">
                                                    <div class="mf-file-icon mf-excel">
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </div>
                                                    <span>Datos proyecto.xlsx</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="mf-tag mf-tag-green">
                                                    Proyectos
                                                </span>
                                            </td>
                                            <td>1.1 MB</td>
                                            <td>Ayer, 16:42</td>
                                            <td>
                                                <div class="mf-file-actions">
                                                    <a href="/view/2"
                                                    target="_blank"
                                                    rel="noopener"
                                                    title="Visualizar">
                                                        <i class="fa fa-eye"></i>
                                                    </a>

                                                    <button type="button" title="Descargar">
                                                        <i class="fa fa-download"></i>
                                                    </button>

                                                    <button type="button" title="Editar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>

                                                    <button type="button" title="Eliminar">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <div class="mf-file">
                                                    <div class="mf-file-icon mf-word">
                                                        <i class="fa fa-file-word-o"></i>
                                                    </div>
                                                    <span>Acta de reunión.docx</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="mf-tag mf-tag-blue">
                                                    Administrativo
                                                </span>
                                            </td>
                                            <td>540 KB</td>
                                            <td>Ayer, 11:03</td>
                                            <td>
                                                <div class="mf-file-actions">
                                                    <a href="/view/3"
                                                    target="_blank"
                                                    rel="noopener"
                                                    title="Visualizar">
                                                        <i class="fa fa-eye"></i>
                                                    </a>

                                                    <button type="button" title="Descargar">
                                                        <i class="fa fa-download"></i>
                                                    </button>

                                                    <button type="button" title="Editar">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>

                                                    <button type="button" title="Eliminar">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    <!-- Actividad reciente -->
                    <div class="col-xl-5">
                        <div class="mf-panel">

                            <div class="mf-panel-header">
                                <h2>
                                    <i class="fa fa-line-chart"></i>
                                    Actividad reciente
                                </h2>
                            </div>

                            <div class="mf-activity-list">

                                <div class="mf-activity">
                                    <div class="mf-activity-icon mf-activity-upload">
                                        <i class="fa fa-upload"></i>
                                    </div>

                                    <div class="mf-activity-description">
                                        Se subió un archivo:
                                        <strong>Informe mensual.pdf</strong>
                                    </div>

                                    <span class="mf-activity-date">
                                        Hoy, 09:20
                                    </span>
                                </div>

                                <div class="mf-activity">
                                    <div class="mf-activity-icon mf-activity-edit">
                                        <i class="fa fa-pencil"></i>
                                    </div>

                                    <div class="mf-activity-description">
                                        Se actualizó:
                                        <strong>Plan de trabajo.docx</strong>
                                    </div>

                                    <span class="mf-activity-date">
                                        Ayer, 15:18
                                    </span>
                                </div>

                                <div class="mf-activity">
                                    <div class="mf-activity-icon mf-activity-delete">
                                        <i class="fa fa-trash-o"></i>
                                    </div>

                                    <div class="mf-activity-description">
                                        Se eliminó:
                                        <strong>Documento temporal.pdf</strong>
                                    </div>

                                    <span class="mf-activity-date">
                                        Ayer, 10:47
                                    </span>
                                </div>

                            </div>

                        </div>
                    </div>

                </section>

            </div>

        </main>
    <?php else: ?>
        <main class="mf-home">
            <section class="mf-hero d-flex align-items-center"
                    style="min-height: calc(100vh - 65px);">

                <div class="container">
                    <div class="row align-items-center">

                        <div class="col-lg-7">

                            <h1>
                                Todos tus archivos,<br>
                                en un solo lugar.
                            </h1>

                            <p>
                                Organiza, almacena y consulta tus documentos
                                de forma fácil y segura.
                                Inicia sesión para acceder a tu espacio personal.
                            </p>

                            <div class="mf-hero-actions">
                                <a href="/login" class="mf-btn mf-btn-primary">
                                    <i class="fa fa-sign-in"></i>
                                    Iniciar sesión
                                </a>
                            </div>

                        </div>

                        <div class="col-lg-5 text-center">
                            <img src="/Assets/Images/fondo.png"
                                alt="Management Files"
                                class="mf-hero-image">
                        </div>

                    </div>
                </div>

            </section>

        </main>
    <?php endif; ?>
   
</div>


<?php include(VIEW_PATH.'Layouts'.DIRECTORY_SEPARATOR.'body.php');?>