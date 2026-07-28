<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title','TechFix') – TechFix Marketplace</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
  :root { --tf-primary:#06BBCC; --tf-dark:#0E2A3B; }
  body  { background:linear-gradient(135deg,#0E2A3B 0%,#06BBCC 100%); min-height:100vh; font-family:'Segoe UI',sans-serif; }
  .card-auth { border:none; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,.25); }
  .btn-primary { background:var(--tf-primary); border-color:var(--tf-primary); }
  .btn-primary:hover { background:#058f9e; border-color:#058f9e; }
  .brand-logo { color:var(--tf-primary); font-size:1.8rem; font-weight:800; text-decoration:none; }
  .form-control:focus { border-color:var(--tf-primary); box-shadow:0 0 0 .2rem rgba(6,187,204,.25); }
  /* Password toggle styling to ensure visibility */
  .pw-field-wrapper { position: relative; }
  .pw-toggle-btn { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: rgba(255,255,255,0.9); padding:4px 6px; display:inline-flex; align-items:center; justify-content:center; cursor:pointer; z-index:40 }
  /* Make input-group buttons visible on dark auth background */
  .input-group .btn { z-index:40; color: rgba(255,255,255,0.9); border-color: rgba(255,255,255,0.12); background: transparent; }
</style>
</head>
<body class="d-flex align-items-center justify-content-center py-5">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-12 col-md-5">
      <div class="text-center mb-4">
        <a href="{{ route('home') }}" class="brand-logo">
          <i class="bi bi-wrench-adjustable-circle-fill me-1"></i>TechFix
        </a>
        <p class="text-white-50 small mt-1">Professional Home Services Marketplace</p>
      </div>
      <div class="card card-auth p-4 p-md-5">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif
        @yield('content')
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Ensure password toggle buttons are visible/attached for simple auth pages
(function(){
  document.querySelectorAll('input[type="password"]').forEach(function(input){
    if (input.dataset.pwToggleAttached) return;
    var parent = input.closest('.input-group') || input.parentNode;
    // if there's already a button with an eye icon next to the input, mark attached
    var existingBtn = parent.querySelector('button');
    if (existingBtn && parent.querySelector('.bi-eye')) { input.dataset.pwToggleAttached = '1'; return; }
    // otherwise append a simple toggle
    try{
      var btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'btn btn-outline-secondary';
      btn.innerHTML = '<i class="bi bi-eye"></i>';
      btn.addEventListener('click', function(){ if (input.type==='password'){ input.type='text'; btn.querySelector('i').className='bi bi-eye-slash'; } else { input.type='password'; btn.querySelector('i').className='bi bi-eye'; } input.focus(); });
      parent.appendChild(btn);
      input.dataset.pwToggleAttached = '1';
    } catch(e){}
  });
})();
</script>
<script>
// Generic toggle handler for .toggle-password (Bootstrap Icons)
document.addEventListener('click', function(e){
  var btn = e.target.closest('.toggle-password');
  if (!btn) return;
  var selector = btn.getAttribute('data-target');
  var input = selector ? document.querySelector(selector) : btn.parentNode.querySelector('input[type="password"], input[type="text"]');
  if (!input) return;
  if (input.type === 'password') { input.type = 'text'; var icon = btn.querySelector('i'); if (icon) { icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); } }
  else { input.type = 'password'; var icon = btn.querySelector('i'); if (icon) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); } }
});
</script>
</body>
</html>
