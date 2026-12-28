<CodeBlock language="html" editable>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Pelanggan</title>


<style>
body {
font-family: Arial, sans-serif;
background: #f1f5f9;
display: flex;
justify-content: center;
align-items: center;
min-height: 100vh;
}

.container {
background: white;
width: 350px;
padding: 30px;
border-radius: 12px;
box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

h2 {
text-align: center;
color: #2563eb;
}

label {
display: block;
margin-top: 15px;
}

input {
width: 100%;
padding: 10px;
margin-top: 5px;
box-sizing: border-box;
}

button {
width: 100%;
padding: 12px;
margin-top: 20px;
background: #2563eb;
color: white;
border: none;
border-radius: 5px;
cursor: pointer;
}

.error {
color: red;
font-size: 13px;
}

.link {
text-align: center;
margin-top: 15px;
}
</style>

</head>


<body>


<div class="container">


<h2>Daftar Akun</h2>
<p style="text-align:center">Sistem Informasi Antrean Kantin</p>

@if ($errors->any())
<div class="error">
@foreach ($errors->all() as $error)
<p>{{ $error }}</p>
@endforeach
</div>
@endif

<form action="{{ route('register.store') }}" method="POST">
@csrf

<label>Nama Lengkap</label>
<input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Masukkan nama lengkap" required>

<label>Email</label>
<input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email" required>

<label>Password</label>
<input type="password" name="password"
               placeholder="Masukkan password" required>

<label>Konfirmasi Password</label>
<input type="password" name="password_confirmation"
               placeholder="Ulangi password" required>

<button type="submit">Daftar Sekarang</button>
</form>

<div class="link">
Sudah punya akun?
<a href="{{ route('login') }}">Login</a>
</div>

</div>


</body>
</html>
</CodeBlock>