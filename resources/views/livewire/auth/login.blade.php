<div>
    <main>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-4">

                    @if (session()->has('error'))
                        <div class="alert alert-danger">{{ session('error') }} </div>
                    @endif

                    <form class="card p-4 shadow align-content-center" wire:submit.prevent='login'>
                        <img src="./img/1000_F_339565997_c6qql4K23R6pgWrrxGHPgajx82kKudXN.jpg"
                            class="mx-auto mb-2 d-block" width="55" height="55">
                        <h3 class="h3 mb-3 text-center">Login</h3>
                        <div class="mb-2 form-floating">
                            <input type="email" class="form-control" id="floatingInput" wire:model="email" />
                            <label for="floatingInput">Email</label>
                        </div>
                        <div class="mb-1 form-floating">
                            <input type="password" class="form-control" id="floatingPassword" wire:model="password" />
                            <label for="floatingPassword">Senha</label>
                        </div>
                        <p class="mb-4"><a
                                class="link-offset-2 link-offset-3-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover"
                                href="recSenha.html">Esqueceu a senha?</a></p>
                        <button class="btn btn-primary w-100 py-2" type="submit">
                            Entrar
                        </button>
                        <p class="mt-3 text-center">Não tem uma conta? <a
                                class="link-offset-2 link-offset-3-hover link-underline link-underline-opacity-0 link-underline-opacity-75-hover"
                                href="cadastro.html">Cadastre-se</a></p>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
