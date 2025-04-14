<footer class="footer">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-6 p-0 footer-copyright">
        <p class="mb-0">Copyright {{date('Y')}} <a href="javascript:void(0)">{{ env('APP_NAME') }}</a>.</p>
      </div>
      <div class="col-md-6 p-0">
        <p class="heart mb-0">Hand crafted &amp; made with
          <svg class="footer-icon">
            <use href="{{ asset('backend/svg/icon-sprite.svg#heart')}}"></use>
          </svg>
        </p>
      </div>
    </div>
  </div>
</footer>

<script>
  $(document).ready(function() {
        // Check if the success message exists
        if ($(".alert-success").length) {
            // Set a timeout to hide the success message after 3 seconds
            setTimeout(function() {
                $(".alert-success").fadeOut("slow", function() {
                    // Optionally, remove the element from the DOM after fade out
                    $(this).remove();
                });
            }, 3000); // 3000 milliseconds = 3 seconds
        }

        if ($(".alert-danger").length) {
            setTimeout(function() {
                $(".alert-danger").fadeOut("slow", function() {
                    $(this).remove();
                });
            }, 3000);
        }
    });
</script>

<script>
  $(document).ready(function () {
        if (CKEDITOR.instances['text-box']) {
            CKEDITOR.instances['text-box'].destroy(); // Destroy existing instance
        }

        $('#text-box').ckeditor({
            removePlugins: 'image,uploadimage',
            // toolbar: [
            //     ['Bold', 'Italic', 'Underline'],
            //     ['NumberedList', 'BulletedList'],
            //     ['Link', 'Unlink']
            // ]
        });
    });

</script>
