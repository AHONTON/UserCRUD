<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Détails de l'Utilisateur</h4>
                    </div>
                    <div class="card-body">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Nom :</strong>
                                <p class="form-control-plaintext">{{ $user->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Prénom :</strong>
                                <p class="form-control-plaintext">{{ $user->prenom }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Email :</strong>
                                <p class="form-control-plaintext">{{ $user->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Téléphone :</strong>
                                <p class="form-control-plaintext">{{ $user->telephone }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Âge :</strong>
                                <p class="form-control-plaintext">{{ $user->age }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Sexe :</strong>
                                <p class="form-control-plaintext">
                                    @if($user->sexe === 'M')
                                        <span class="badge bg-info">Masculin</span>
                                    @elseif($user->sexe === 'F')
                                        <span class="badge bg-warning text-dark">Féminin</span>
                                    @else
                                        <span class="badge bg-secondary">Non précisé</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <strong>Adresse :</strong>
                            <p class="form-control-plaintext">{{ $user->adresse }}</p>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour à la liste
                            </a>
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>
