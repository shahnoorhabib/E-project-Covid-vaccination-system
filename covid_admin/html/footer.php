
      <footer class="admin-footer">
        <div class="container-fluid px-3 px-lg-4">
            <div class="logo">
                
                </div>
          <span style="color:var(--admin-muted);font-size:.82rem;">💉 Protecting communities, one dose at a time.</span>
        </div>
      </footer>
    </div><!-- /.admin-main -->
  </div><!-- /.admin-shell -->

  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>
  <script>
  // Confirm delete helper
  document.querySelectorAll('[data-confirm]').forEach(el=>{
    el.addEventListener('click',function(e){
      if(!confirm(this.dataset.confirm||'Are you sure?')) e.preventDefault();
    });
  });
  // Form validation
  document.querySelectorAll('.needs-validation').forEach(form=>{
    form.addEventListener('submit',function(e){
      if(!form.checkValidity()){e.preventDefault();e.stopPropagation();}
      form.classList.add('was-validated');
    });
  });
  </script>
</body>
</html>
