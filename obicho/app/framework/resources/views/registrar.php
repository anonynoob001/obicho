<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
<meta charset="utf-8">
<title>Legacy Store | Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content>
<meta name="author" content>

<link href="assets/css/vendor.min.css" rel="stylesheet">
<link href="assets/css/app.min.css" rel="stylesheet">

</head>
<body class="pace-top">

<div id="app" class="app app-full-height app-without-header">

<div class="login">

<div class="login-content">
<form action="criar" method="POST" name="login_form">
<h1 class="text-center">Efetue o registro</h1>
<div class="text-body text-opacity-50 text-center mb-4">
Coloque seu dados para continuar.
</div>
<div class="mb-3">
<label class="form-label">Usuário <span class="text-danger">*</span></label>
<input type="text" class="form-control form-control-lg fs-body" name="usuario" placeholder="Usuário">
</div>
<div class="mb-3">
<label class="form-label">Email <span class="text-danger">*</span></label>
<input type="text" class="form-control form-control-lg fs-body" name="email" placeholder="Email">
</div>
<div class="mb-3">
<label class="form-label">Chave <span class="text-danger">*</span></label>
<input type="text" class="form-control form-control-lg fs-body" name="chave" placeholder="chave">
</div>
<div class="mb-3">
<div class="d-flex">
<label class="form-label">Senha <span class="text-danger">*</span></label>
</div>
<input type="password" name="password" class="form-control form-control-lg" placeholder="Senha">
</div>
<div class="mb-3">
<div class="d-flex">
<label class="form-label">Convite <span class="text-danger">*</span></label>
</div>
<input type="password" name="convite" class="form-control form-control-lg" placeholder="Senha">
</div>
<div class="mb-3">
<div class="form-check">
<input class="form-check-input" type="checkbox" value id="customCheck1">
<label class="form-check-label" for="customCheck1">Aceito os termos</label>
</div>
</div>
<button type="submit" class="btn btn-info btn-lg d-block w-100 fw-semibold mb-3">Registrar</button>
<div class="text-center text-body text-opacity-50">
Você já tem uma conta? <a href="./">Logar</a>.
</div>
</form>
</div>

</div>


<a href="#" data-toggle="scroll-to-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>


</div>


<script src="assets/js/vendor.min.js" type="a8f3599e051f0b00a16bb54b-text/javascript"></script>
<script src="assets/js/app.min.js" type="a8f3599e051f0b00a16bb54b-text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	

<script async src="https://www.googletagmanager.com/gtag/js?id=G-Y3Q0VGQKY3" type="a8f3599e051f0b00a16bb54b-text/javascript"></script>
<script type="a8f3599e051f0b00a16bb54b-text/javascript">
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-Y3Q0VGQKY3');
</script>
<script src="../cdn-cgi/scripts/7d0fa10a/cloudflare-static/rocket-loader.min.js" data-cf-settings="a8f3599e051f0b00a16bb54b-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/v8b253dfea2ab4077af8c6f58422dfbfd1689876627854" integrity="sha512-bjgnUKX4azu3dLTVtie9u6TKqgx29RBwfj3QXYt5EKfWM/9hPSAI/4qcV5NACjwAo8UtTeWefx6Zq5PHcMm7Tg==" data-cf-beacon='{"rayId":"7f8822d2d8a2941d","version":"2023.8.0","r":1,"b":1,"token":"4db8c6ef997743fda032d4f73cfeff63","si":100}' crossorigin="anonymous"></script>
</body>
	
<?php if (isset($_SESSION['flashmsg'])) {
                    $txt = $_SESSION['flashmsg']["text"];
                    $type = $_SESSION['flashmsg']["type"];
                    unset($_SESSION['flashmsg']); ?>
                    <script>toastr.<?=$type?>('<?=$txt?>', "Legacy Store")</script>
                  <?php } ?>
</html>
