<x-layout>
    <section class="container my-5">
        <div class="row justify-content-center ">
            <div class="col-12">
                <h2 class="h1 text-center">REGISTRATI</h2>
            </div>
            @if (session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
                <script>
                    window.onload = function() {
                        window.scrollTo(0, document.body.scrollHeight);
                    };
                </script>
            @endif
            <form class="col-6 box-form" method="POST" action="{{ route('confirmRegistration') }}">
                @csrf
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input name="mail" type="email" class="form-control" id="exampleInputEmail1"
                        aria-describedby="emailHelp">

                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Nome</label>
                    <input name="name" type="nome" class="form-control" id="exampleInputPassword1">
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </section>
</x-layout>
