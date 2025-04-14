
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="modal-toggle-wrapper">
                    <ul class="modal-img">
                        <li> <img src="{{ asset('backend/images/gif/danger.gif')}}" alt="error"></li>
                    </ul>
                    <h4 class="text-center pb-2">Are you sure you want to delete this?</h4>
                    <p class="text-center">Do you want to proceed with deleting this?</p>
                    <div class="modal-footer">
                    <button class="btn btn-danger" id="confirmDelete" type="button" data-user-id="1">Yes, Delete</button>
                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>

$('#confirmDelete').on('click', function() {
    let link =$(this).data('url');
    //alert(link);
    window.location.href = link;
});

</script>
