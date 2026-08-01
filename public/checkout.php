<!DOCTYPE html>
<html lang="es">

<head>
  <title>Tinajero Tech - Checkout Pro</title>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- Bootstrap 5.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" type="text/css" href="css/index.css" />

  <!-- Mercado Pago SDK V2 -->
  <script src="https://sdk.mercadopago.com/js/v2"></script>
  
  <!-- Inject MP_PUBLIC_KEY from backend -->
  <script>
    window.mpPublicKey = "<?php echo $_ENV['MP_PUBLIC_KEY']; ?>";
  </script>
  <script type="text/javascript" src="js/index.js" defer></script>
</head>

<body>
  <main class="py-5">
    <!-- Shopping Cart -->
    <section class="shopping-cart container-fluid" id="shopping-cart-section">
      <div class="row justify-content-center">
        <!-- Usar col-12 col-xxl-10 para maximizar espacio en desktop, col-xl-11 antes -->
        <div class="col-12 col-xl-11 col-xxl-10">
          <div class="block-heading text-center mb-5">
            <h2 class="fw-bold text-primary">Tinajero Tech Store</h2>
            <p class="text-muted">Proceso de pago rápido y seguro integrado con Mercado Pago</p>
          </div>
          
          <div class="content card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="row g-0 flex-column flex-lg-row">
              <!-- Cart Items -->
              <div class="col-lg-8 p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                  <h4 class="fw-bold mb-0">Carrito de Compras</h4>
                </div>
                
                <hr class="my-4">
                
                <div class="product-item d-flex flex-column flex-sm-row align-items-center gap-4 mb-4">
                  <input type="hidden" id="product-id" value="1234" />
                  <div class="flex-shrink-0 text-center">
                    <img id="product-image" class="img-fluid rounded-3 bg-light p-2 shadow-sm" alt="Dispositivo Móvil" src="https://dummyimage.com/600x400/009ee3/ffffff&text=Dispositivo+Movil" style="width: 140px; height: 120px; object-fit: contain;" />
                  </div>
                  <div class="flex-grow-1 product-detail text-center text-sm-start">
                    <h5 class="fw-bold mb-1 text-dark fs-4" id="product-description">Punto de Venta Móvil</h5>
                    <p id="product-details" class="text-muted mb-3">Dispositivo de tienda móvil de comercio electrónico</p>
                    <h5 class="fw-bold text-primary fs-3 mb-0">$<span id="unit-price">150</span></h5>
                  </div>
                  <div class="flex-shrink-0 quantity-control text-center text-sm-end d-flex flex-column align-items-center align-items-sm-end">
                    <label for="quantity" class="form-label text-muted fw-semibold">Cantidad</label>
                    <input type="number" id="quantity" value="1" min="1" class="form-control text-center fw-bold shadow-sm fs-5" style="width: 90px;" readonly />
                  </div>
                </div>
                
              </div>
              
              <!-- Order Summary -->
              <div class="col-lg-4 bg-light p-4 p-md-5 d-flex flex-column justify-content-center border-start-lg">
                <h4 class="fw-bold mb-4">Resumen</h4>
                
                <div class="d-flex justify-content-between mb-3 fs-5">
                  <span class="text-muted">Subtotal</span>
                  <span class="fw-bold" id="cart-total">$150</span>
                </div>
                
                <hr class="my-4">
                
                <button class="btn btn-primary btn-lg w-100 rounded-pill shadow-sm fw-semibold fs-5 py-3" id="checkout-btn">
                  Pagar ahora
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Payment Section -->
    <section class="payment-form container hidden fade-in" id="payment-section">
      <div class="row justify-content-center">
        <!-- Expanded container to col-lg-10 col-xl-8 for comfortable brick width -->
        <div class="col-lg-10 col-xl-8 col-xxl-6">
          <div class="block-heading text-center mb-5">
            <h2 class="fw-bold text-primary">Finalizar Compra</h2>
            <p class="text-muted">Estás a un paso de completar tu pedido.</p>
          </div>
          
          <div class="form-payment card border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Order Summary Banner -->
            <div class="products bg-primary bg-opacity-10 p-4 border-bottom border-primary border-opacity-25">
              <h5 class="fw-bold mb-3 text-primary">Detalle de orden</h5>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <p class="mb-0 fw-medium fs-5">Punto de Venta Móvil x <span id="summary-quantity">1</span></p>
                <span class="fw-bold fs-5" id="summary-price">$150</span>
              </div>
              <hr class="border-primary border-opacity-25 my-3">
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold fs-4">Total</span>
                <span class="fw-bold fs-4 text-primary" id="summary-total">$150</span>
              </div>
            </div>
            
            <!-- Mercado Pago Brick Container -->
            <div class="payment-details p-4 p-md-5">
              <div id="button-checkout" class="mb-4"></div>
              
              <div class="text-center mt-4">
                <a id="go-back" class="text-decoration-none text-muted fw-medium fs-5 d-inline-flex align-items-center transition-all hover-primary" style="cursor:pointer;">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-arrow-left me-2" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                  </svg>
                  Volver al carrito
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="bg-white border-top py-4 mt-5">
    <div class="container text-center">
      <div class="mb-3">
        <a href="https://tinajerotech.com" target="_blank" class="text-decoration-none">
          <h4 class="fw-bold text-dark mb-0">Tinajero Tech</h4>
        </a>
      </div>
      <p class="text-muted small mb-0">© 2026 Tinajero Tech. Todos los derechos reservados.</p>
      <p class="text-muted small mt-1">
        Soluciones de tecnología.
      </p>
    </div>
  </footer>
</body>

</html>