<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch">
                        <div class="card-body p-6">
                            <form id="formUpdateBlog">
                                <div class="modal-body">
                                    <div class="mb-4">
                                        <label for="titulo_blog" class="form-label">Título</label>
                                        <input type="text" class="form-control" id="titulo_blog" name="titulo_blog"
                                            placeholder="Título del artículo" value="<?= $blog['titulo_blog'] ?>"
                                            required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="fecha_blog" class="form-label">Fecha</label>
                                        <input type="date" class="form-control" id="fecha_blog"
                                            value="<?= $blog['fecha_blog'] ?>" name="fecha_blog" required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="portada_imagen" class="form-label">Portada</label>
                                        <input type="hidden" name="imagen" <?= $blog['portada_imagen'] ?>
                                            id="imagen_guardada">

                                        <div class="dropzone">
                                            <div class="fallback">
                                                <input name="file" type="file"
                                                    accept="image/png, image/jpeg, image/jpg">
                                            </div>
                                            <div class="dz-message needsclick">
                                                <i class="bx bx-cloud-upload fs-48 text-primary"></i>
                                                <h3>Arrastra archivos aquí o haz clic.</h3>
                                                <span class="text-muted fs-13">
                                                    Solo se permite subir una imagen.
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="fuente_blog" class="form-label">Fuente</label>
                                        <input type="text" class="form-control" id="fuente_blog"
                                            value="<?= $blog['fuente_blog'] ?>" name="fuente_blog"
                                            placeholder="Nombre de la fuente o autor">
                                    </div>

                                    <div class="mb-4">
                                        <label for="enlace_blog" class="form-label">Enlace</label>
                                        <input type="url" class="form-control" id="enlace_blog" name="enlace_blog"
                                            placeholder="https://sitio.com/articulo" value="<?= $blog['enlace_blog'] ?>">
                                    </div>

                                    <div class="mb-4">
                                        <label for="descripcion" class="form-label">Descripción</label>
                                        <input type="hidden" name="descripcion" id="descripcion">
                                        <!-- Para enviar por AJAX -->

                                        <div class="editor">
                                            <div id="quillEditor" style="height: 200px;"></div>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="metadescripcion" class="form-label">Metadescripcion</label>
                                        <input type="text" class="form-control" id="metadescripcion"
                                            value="<?= $blog['metadescripcion'] ?>" name="metadescripcion"
                                            placeholder="Metadescripcion del artículo">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <a href="<?= base_url('dashboard/config/blog') ?>"
                                        class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-primary">Crear Artículo</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->

    <script>
        let quill;

        // Inicializar Quill cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function () {
            const editor = document.getElementById('quillEditor');
            if (editor) {
                quill = new Quill('#quillEditor', {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            ['bold', 'italic', 'underline', 'strike'],
                            ['link'],
                            ['blockquote', 'code-block'],
                            [{ 'header': 1 }, { 'header': 2 }],
                            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                            [{ 'script': 'sub' }, { 'script': 'super' }],
                            [{ 'indent': '-1' }, { 'indent': '+1' }],
                            [{ 'direction': 'rtl' }],
                            [{ 'size': ['small', false, 'large', 'huge'] }],
                            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                            [{ 'color': [] }, { 'background': [] }],
                            ['clean']
                        ],
                        // Para manejar la subida de imágenes
                    }
                });

                //Precargar contenido existente
                const descripcion = `<?= addslashes($blog['descripcion']) ?>`;
                if (descripcion) {
                    quill.root.innerHTML = descripcion;
                }
            }
        });
    </script>