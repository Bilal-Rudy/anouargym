<body class="d-flex justify-content-center align-items-center vh-100">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="card p-4 shadow" style="width: 400px;">

<form action="{{ route('members.login.submit') }}" method="POST" >
    @csrf
    <h3 class="mb-4 text-center">Connexion Member</h3>

    <div class="mb-3">
        <label for="email" class="form-label">Email :</label>
        <input type="email" name="email" id="email" class="form-control" placeholder="Entrez votre email" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Numéro de téléphone :</label>
        <input type="text" name="phone" id="phone" class="form-control" placeholder="Entrez votre téléphone" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
</form>

</div>
</body>
