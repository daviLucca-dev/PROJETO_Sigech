import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/login_teste.js',
                'resources/css/SplashPage.css',
                'resources/js/SplashPage.js',
                'resources/css/LoginPage.css',
                'resources/js/LoginPage.js',
                'resources/css/login_teste.css',
                'resources/css/FuncionarioHome.css',
                'resources/js/FuncionarioHome.js',

                // RETIRAR CHAVE
                'resources/css/RetirarChave.css',
                'resources/js/RetirarChave.js',

                // DEVOLVER CHAVE
                'resources/js/DevolverChave.js',

                // MINHAS MOVIMENTAÇÕES
                'resources/css/MinhasMovimentacoes.css',

                // HISTÓRICO
                'resources/css/Historico.css',

                // PERFIL
                'resources/css/Perfil.css',
                'resources/js/Perfil.js',

                // AJUDA
                'resources/css/Ajuda.css',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
