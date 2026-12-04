@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white rounded-top-4 d-flex align-items-center">
                    <i class="bi bi-envelope-fill me-2"></i>
                    <h5 class="mb-0">Nouveau message</h5>
                </div>

                <div class="card-body bg-light rounded-bottom-4">
                    @if(session('success'))
                        <div class="alert alert-success animate__animated animate__fadeInDown">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('messagerie.nouveau.envoyer') }}" method="POST" id="formMessage">



                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label">📧 Email du destinataire</label>
                            <input type="email" name="email" class="form-control rounded-3 shadow-sm" placeholder="ex: utilisateur@example.com" required>
                        </div>

                        <div class="mb-4">
                            <label for="contenu" class="form-label">💬 Message</label>
                            <textarea name="contenu" class="form-control rounded-3 shadow-sm" rows="5" placeholder="Tapez votre message ici..." required></textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4 position-relative" id="btnSubmit">
                                <span class="spinner-border spinner-border-sm me-2 d-none" role="status" id="loader"></span>
                                <i class="bi bi-send-fill me-1"></i> Envoyer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.getElementById('formMessage').addEventListener('submit', function() {
        const loader = document.getElementById('loader');
        const button = document.getElementById('btnSubmit');
        loader.classList.remove('d-none');
        button.setAttribute('disabled', 'true');
    });
</script>
@endsection







