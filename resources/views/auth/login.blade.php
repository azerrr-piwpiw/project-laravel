<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
/* === CSS Sama persis punyamu di atas === */
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
  * { font-family: 'Inter', sans-serif; }
  body {
    background: linear-gradient(-45deg, #667eea, #764ba2, #f093fb, #f5576c);
    background-size: 400% 400%;
    animation: gradientShift 15s ease infinite;
    position: relative;
    overflow: hidden;
  }
  body::before {
    content: '';
    position: fixed;top: 0;left: 0;width: 100%;height: 100%;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" style="stop-color:rgba(255,255,255,0.1)"/><stop offset="100%" style="stop-color:rgba(255,255,255,0)"/></radialGradient></defs><circle cx="200" cy="200" r="100" fill="url(%23a)"/><circle cx="800" cy="300" r="150" fill="url(%23a)"/><circle cx="400" cy="700" r="80" fill="url(%23a)"/><circle cx="900" cy="800" r="120" fill="url(%23a)"/></svg>') repeat;
    opacity: 0.5; pointer-events: none;
  }
  @keyframes gradientShift { 0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%} }
  @keyframes fadeInUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
  @keyframes shake { 0%,100%{transform:translateX(0)} 20%,60%{transform:translateX(-5px)} 40%,80%{transform:translateX(5px)} }
  @keyframes pulse { 0%,100%{box-shadow:0 0 0 0 rgba(168,85,247,0.4)}50%{box-shadow:0 0 0 10px rgba(168,85,247,0)} }
  .login-container{animation:fadeInUp .8s ease-out;backdrop-filter:blur(20px);background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:24px;box-shadow:0 25px 50px -12px rgba(0,0,0,.25),0 0 0 1px rgba(255,255,255,.1);overflow:hidden;}
  .input-group{position:relative;margin-bottom:1.5rem}
  .input-field{width:100%;padding:1rem 1rem 1rem 3.5rem;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);border-radius:16px;color:white}
  .input-field:focus{outline:none;background:rgba(255,255,255,.15);border-color:rgba(168,85,247,.6);box-shadow:0 0 0 3px rgba(168,85,247,.1)}
  .input-icon{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.6)}
  .password-toggle{position:absolute;right:1rem;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.6);cursor:pointer}
  .btn-login{width:100%;padding:1rem 2rem;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);border:none;border-radius:16px;color:white;font-weight:600;font-size:1.1rem;cursor:pointer;box-shadow:0 8px 25px rgba(102,126,234,.3)}
  .btn-login:hover{transform:translateY(-2px)}
  .checkbox-container{display:flex;align-items:center;margin-bottom:1.5rem}
  .custom-checkbox{position:relative;width:20px;height:20px;margin-right:.75rem}
  .custom-checkbox input{opacity:0;width:100%;height:100%;position:absolute;cursor:pointer}
  .checkmark{position:absolute;top:0;left:0;height:20px;width:20px;background:rgba(255,255,255,.1);border:2px solid rgba(255,255,255,.3);border-radius:6px}
  .custom-checkbox input:checked~.checkmark{background:linear-gradient(135deg,#667eea,#764ba2);border-color:#667eea}
  .logo-container{text-align:center;margin-bottom:2rem}
  .logo{width:80px;height:80px;background:linear-gradient(135deg,#667eea,#764ba2);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:white;font-size:2rem;margin-bottom:1rem;animation:pulse 2s ease-in-out infinite}
  .welcome-text{color:white;font-size:2rem;font-weight:700}
  .subtitle{color:rgba(255,255,255,.7);font-size:1rem;margin-bottom:1.5rem}
  .shake{animation:shake .5s}
</style>
</head>
<body>
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="login-container w-full max-w-md p-8">
      <!-- Logo & Welcome -->
      <div class="logo-container">
        <div class="logo"><i class="fas fa-lock"></i></div>
        <h1 class="welcome-text">Welcome</h1>
        <p class="subtitle">Please sign in to continue</p>
      </div>

      <!-- Laravel Login Form -->
      <form id="loginForm" method="POST" action="{{ route('login') }}" onsubmit="return validateForm()">
        @csrf

        <!-- Email -->
        <div class="input-group">
          <div class="input-icon"><i class="fas fa-envelope"></i></div>
          <input id="email" type="email" name="email" class="input-field" placeholder="Enter your email" value="{{ old('email') }}" required autofocus>
        </div>
        @error('email')
          <p class="text-red-400 text-sm mb-3">{{ $message }}</p>
        @enderror

        <!-- Password -->
        <div class="input-group">
          <div class="input-icon"><i class="fas fa-lock"></i></div>
          <input id="password" type="password" name="password" class="input-field" placeholder="Enter your password" required>
          <div class="password-toggle" onclick="togglePassword()">
            <i class="fas fa-eye" id="toggleIcon"></i>
          </div>
        </div>
        @error('password')
          <p class="text-red-400 text-sm mb-3">{{ $message }}</p>
        @enderror

        <!-- Remember -->
        <div class="checkbox-container">
          <label class="custom-checkbox">
            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <span class="checkmark"></span>
          </label>
          <label for="remember" class="text-white text-sm cursor-pointer">Remember me</label>
        </div>

        <!-- Submit -->
        <button type="submit" id="loginBtn" class="btn-login">
          <span id="btnText">Sign In</span>
        </button>

        <!-- Forgot -->
        <p class="text-center mt-4">
          <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
        </p>
      </form>
    </div>
  </div>

<script>
function togglePassword() {
  const passwordField = document.getElementById('password');
  const toggleIcon = document.getElementById('toggleIcon');
  if (passwordField.type === 'password') {
    passwordField.type = 'text';
    toggleIcon.className = 'fas fa-eye-slash';
  } else {
    passwordField.type = 'password';
    toggleIcon.className = 'fas fa-eye';
  }
}
function validateForm(){
  let email=document.getElementById("email").value.trim();
  let password=document.getElementById("password").value.trim();
  let container=document.querySelector(".login-container");
  if(email===""||password===""){
    container.classList.add("shake");
    setTimeout(()=>container.classList.remove("shake"),500);
    return false;
  }
  return true;
}
</script>
</body>
</html>