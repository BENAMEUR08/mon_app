<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire de Contact</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5 bg-light">

<div class="container">
  <h2 class="mb-4">Envoyer un message</h2>

  @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('contact.store') }}">
      @csrf
      <div class="mb-3">
          <label class="form-label">Nom</label>
          <input type="text" name="nom" class="form-control" required>
      </div>

      <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea name="message" class="form-control" rows="4" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Envoyer</button>
  </form>
</div>

</body>
</html>
