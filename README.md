# Site de casamento

Site de casamento em Laravel e Vue: informações da festa, dress code e uma lista de presentes. Na lista, cada presente é uma meta, e os convidados contribuem com o valor que quiserem, por Pix ou cartão de crédito.

## O que tem

- **O casamento:** programação, cardápio com horários e mapa do local.
- **Presentes:** metas com barra de progresso. Cada contribuição pode ser paga de duas formas:
  - **Pix:** QR Code e copia e cola gerados no próprio site, sem intermediário. O dinheiro cai direto na sua chave.
  - **Cartão:** pelo Checkout Pro do Mercado Pago. O pagamento é confirmado sozinho pelo webhook.
- **Dress code:** paleta de cores, sugestões de roupa e avisos.
- **Admin** (`/admin`):
  - lista de contribuições, com a confirmação manual dos Pix recebidos;
  - criar, editar e remover presentes.
- **Prévia de link:** tags Open Graph para o link aparecer com imagem no WhatsApp.

## Stack

Laravel 13 (PHP 8.3), Inertia v3, Vue 3, Tailwind v4, Vite e SQLite.

## Rodando localmente

```bash
composer setup
php artisan db:seed
composer dev
```

O `composer setup` instala as dependências, cria o `.env`, gera a chave e roda as migrations. O `db:seed` cria uma lista de presentes de exemplo.

## Configuração

Tudo fica no `.env`. Veja o `.env.example`.

| Variável | Para quê |
| --- | --- |
| `WEDDING_COUPLE` | Nomes do casal, como `Ana & Lucas` |
| `WEDDING_DATE` | Data e hora da festa, no formato `2027-03-26 12:30` |
| `WEDDING_CITY` | Cidade exibida no topo |
| `WEDDING_VENUE_PLACE`, `WEDDING_VENUE_ADDRESS` | Nome e endereço do local. O endereço também é usado no mapa |
| `PIX_KEY` | Sua chave Pix: CPF, e-mail, telefone ou aleatória |
| `PIX_NAME`, `PIX_CITY` | Nome e cidade do recebedor, como estão no banco |
| `MERCADOPAGO_ACCESS_TOKEN` | Access token de produção da sua aplicação no Mercado Pago |
| `ADMIN_PASSWORD` | Senha da área `/admin` |

O resto do conteúdo fica no código:

- **Programação e cardápio:** em `config/wedding.php`.
- **Presentes iniciais:** em `database/seeders/DatabaseSeeder.php`. Depois do deploy, edite os presentes pelo admin.
- **Cores:** são tokens em `resources/css/app.css`.
- **Imagem da prévia de link:** `public/og.jpg`, em 1200×630.

## Como os pagamentos funcionam

**Pix**
- O site monta um BR Code estático com o valor e um identificador `PRESENTE{id}`.
- Pix estático não avisa ninguém quando é pago. Por isso, as contribuições aparecem como pendentes no admin até você conferir no extrato e clicar em confirmar.

**Cartão**
- O convidado é levado ao Checkout Pro do Mercado Pago.
- A confirmação vem pelo webhook `POST /webhooks/mercado-pago`. O site não confia no que chega na notificação: ele sempre consulta o pagamento na API do Mercado Pago antes de marcar como pago.
- Fora de HTTPS, o Mercado Pago não aceita retorno automático nem webhook. Em desenvolvimento, confirme o pagamento manualmente.

## Deploy

Funciona em qualquer servidor com PHP-FPM. O original roda num Raspberry Pi com Caddy e Cloudflare Tunnel, sem nenhuma porta aberta.

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
```

- **`.env` de produção:** use `APP_ENV=production`, `APP_DEBUG=false` e `APP_URL` com `https://`.
- **Webhook:** no painel do Mercado Pago, cadastre `https://seu-dominio/webhooks/mercado-pago` com o evento Pagamentos.
- **Cloudflare:**
  - Crie uma regra no WAF que libera `/webhooks/mercado-pago`.
  - Desligue o Bot Fight Mode, senão as notificações do Mercado Pago são bloqueadas.
- **IP real dos visitantes:** atrás do túnel, o site lê o IP do cabeçalho `CF-Connecting-IP`, para que os limites de requisição valham por visitante.
- **Backup:** faça backup de `database/database.sqlite`. É lá que ficam as contribuições.
- **Cache de configuração:** não rode `config:cache` na sua máquina. Com a configuração em cache, os testes passam a usar o banco de verdade e apagam os dados.

## Testes

```bash
composer test
```

## Licença

MIT
