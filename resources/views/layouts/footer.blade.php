	<!-- Core JS -->
<script src="{{ asset('js/vendor.min.js') }}"></script>
<script src="{{ asset('js/app.min.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('plugins/summernote/dist/summernote-lite.min.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/vendor/jquery.ui.widget.js') }}"></script>
<script src="{{ asset('plugins/blueimp-tmpl/js/tmpl.min.js') }}"></script>
<script src="{{ asset('plugins/blueimp-load-image/js/load-image.all.min.js') }}"></script>
<script src="{{ asset('plugins/blueimp-canvas-to-blob/js/canvas-to-blob.min.js') }}"></script>
<script src="{{ asset('plugins/blueimp-gallery/js/jquery.blueimp-gallery.min.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.iframe-transport.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.fileupload.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.fileupload-process.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.fileupload-image.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.fileupload-audio.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.fileupload-video.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.fileupload-validate.js') }}"></script>
<script src="{{ asset('plugins/blueimp-file-upload/js/jquery.fileupload-ui.js') }}"></script>
<script src="{{ asset('plugins/jquery-migrate/dist/jquery-migrate.min.js') }}"></script>
<script src="{{ asset('plugins/tag-it/js/tag-it.min.js') }}"></script>
<script src="{{ asset('js/demo/page-product-details.demo.js') }}"></script>
<script type="text/javascript">
    $("document").ready(function(){
      setTimeout(function(){
          $("#flashMessage").remove();
      }, 3000 ); 

    });
  </script>
  @stack('foot-scripts')