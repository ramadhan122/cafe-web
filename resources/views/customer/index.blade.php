<!DOCTYPE html>
<html>
<head>
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>Menu Cafe</title>

<style>
body{
    font-family:Arial;
    max-width:1000px;
    margin:auto;
    padding:20px;
}

.menu-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
}

.card{
    border:1px solid #ddd;
    border-radius:12px;
    padding:15px;
}

.btn{
    padding:8px 16px;
    cursor:pointer;
}

.cart{
    margin-top:30px;
    border:2px solid #333;
    padding:20px;
    border-radius:12px;
}

.cart-item{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}
</style>
</head>
<body>

<h1>☕ Menu Cafe</h1>

<div class="menu-grid">

@foreach($menus as $menu)

<div class="card">

    <h3>{{ $menu->name }}</h3>

    <p>
        Rp {{ number_format($menu->price,0,',','.') }}
    </p>

    <button
        class="btn add-btn"
        data-id="{{ $menu->id }}"
    >
        + Tambah
    </button>

</div>

@endforeach

</div>

<div class="cart">

    <h2>🛒 Keranjang</h2>

    <div id="cart-items"></div>

    <hr>

    <h3 id="cart-total">
        Total: Rp 0
    </h3>

</div>
<h2>Nomor Antrean</h2>

<h1 id="queue-number">
    {{ $previewQueue }}
</h1>

<input
    type="text"
    id="customer_name"
    placeholder="Nama Pelanggan"
>
<button id="checkout-btn">
    Checkout
</button>

<script>
document
.getElementById('checkout-btn')
.addEventListener('click', async () => {

    const customerName =
        document.getElementById('customer_name').value;

    if (!customerName.trim()) {
        alert('Nama pelanggan wajib diisi');
        return;
    }

    const confirmOrder = confirm(
        'Apakah Anda yakin ingin membuat pesanan ini? anda tidak bisa membatalkan pesanan setelah konfirmasi ini'
    );

    if (!confirmOrder) {
        return;
    }

    const form = document.createElement('form');

    form.method = 'POST';
    form.action = '/checkout';

    form.innerHTML = `
        <input
            type="hidden"
            name="_token"
            value="{{ csrf_token() }}"
        >

        <input
            type="hidden"
            name="customer_name"
            value="${customerName}"
        >
    `;

    document.body.appendChild(form);

    form.submit();
});

const csrf =
document.querySelector('meta[name="csrf-token"]').content;

function rupiah(number)
{
    return new Intl.NumberFormat('id-ID')
        .format(number);
}

async function loadCart()
{
    const response = await fetch('/cart');

    const data = await response.json();

    let html = '';

    data.items.forEach(item => {

        html += `
        <div class="cart-item">

            <span>
                ${item.name}
                x${item.qty}
            </span>

            <div>

                <button
                    onclick="decrease(${item.id})"
                >
                    -
                </button>

                <button
                    onclick="add(${item.id})"
                >
                    +
                </button>

            </div>

        </div>
        `;
    });

    if(data.items.length === 0)
    {
        html = 'Keranjang kosong';
    }

    document.getElementById('cart-items').innerHTML = html;

    document.getElementById('cart-total')
        .innerHTML =
        `Total: Rp ${rupiah(data.total)}`;
}

async function add(id)
{
    await fetch(`/cart/add/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf
        }
    });

    loadCart();
}

async function decrease(id)
{
    await fetch(`/cart/decrease/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf
        }
    });

    loadCart();
}

document.querySelectorAll('.add-btn')
    .forEach(button => {

        button.addEventListener('click', () => {

            add(button.dataset.id);

        });

    });

loadCart();

</script>

</body>
</html>