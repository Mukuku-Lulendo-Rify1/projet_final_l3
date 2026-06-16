<!DOCTYPE html>
<html>

<head>

    <title>Créer un compte</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<div class="container mt-5" >

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow border-0">

                <div class="card-header bg-primary  text-white text-center ">

                    <h3>
                        Inscription Patient
                    </h3>

                </div>

                <div class="card-body">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form method="POST" action="/register">

                        @csrf

                        {{-- NOM --}}
                        <div class="mb-3">

                            <label class="form-label">
                                Nom
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Votre nom"
                                required
                            >

                        </div>

                        {{-- PRENOM --}}
                        <div class="mb-3">

                            <label class="form-label">
                                Prénom
                            </label>

                            <input
                                type="text"
                                name="prenom"
                                class="form-control"
                                placeholder="Votre prénom"
                                required
                            >

                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Votre email"
                                required
                            >

                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-4">

                            <label class="form-label">
                                Mot de passe
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Votre mot de passe"
                                required
                            >

                        </div>

                        {{-- BOUTON --}}
                        <div class="d-grid">

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                Créer un compte
                            </button>

                        </div>

                    </form>

                </div>

                <div class="card-footer text-center">

                    <a href="/login">

                        J'ai déjà un compte

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>