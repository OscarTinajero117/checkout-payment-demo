// Initialize MercadoPago using the injected public key from backend
const mercadopago = new MercadoPago(window.mpPublicKey, {
  locale: "es-MX",
});

// DOM Elements
const checkoutBtn = document.getElementById("checkout-btn");
const goBackBtn = document.getElementById("go-back");
const quantityInput = document.getElementById("quantity");
const cartTotal = document.getElementById("cart-total");
const summaryPrice = document.getElementById("summary-price");
const summaryQuantity = document.getElementById("summary-quantity");
const summaryTotal = document.getElementById("summary-total");
const unitPriceElement = document.getElementById("unit-price");
const productDescription = document.getElementById("product-description");
const productDetails = document.getElementById("product-details");
const productImage = document.getElementById("product-image");
const productId = document.getElementById("product-id");
const shoppingCartSection = document.getElementById("shopping-cart-section");
const paymentSection = document.getElementById("payment-section");

// Handle call to backend and generate preference
checkoutBtn.addEventListener("click", function () {
  checkoutBtn.disabled = true;
  const originalText = checkoutBtn.innerText;
  checkoutBtn.innerText = "Cargando...";

  const orderData = {
    id: productId.value,
    title: productDescription.innerText,
    description: productDetails.innerText,
    picture_url: productImage.src,
    quantity: quantityInput.value,
    price: unitPriceElement.innerText,
  };

  fetch("/create_preference", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(orderData),
  })
    .then(async function (response) {
      const result = await response.json();
      if (!response.ok) {
        console.error("Backend error:", result);
        throw new Error(result.message || "Failed to create preference");
      }
      return result;
    })
    .then(function (preference) {
      if (!preference.id) {
          throw new Error("No preference ID returned from backend.");
      }
      createCheckoutButton(preference.id);

      // Transition using Vanilla JS classes
      shoppingCartSection.classList.add("hidden");
      paymentSection.classList.remove("hidden");
      checkoutBtn.innerText = originalText;
    })
    .catch(function (error) {
      console.error(error);
      alert("Error inesperado: " + error.message);
      checkoutBtn.disabled = false;
      checkoutBtn.innerText = originalText;
    });
});

function createCheckoutButton(preferenceId) {
  const bricksBuilder = mercadopago.bricks();

  const renderComponent = async (bricksBuilder) => {
    if (window.checkoutButton) window.checkoutButton.unmount();
    await bricksBuilder.create(
      "wallet",
      "button-checkout", 
      {
        initialization: {
          preferenceId: preferenceId,
        },
        customization: {
          texts: {
             valueProp: 'practicality',
          }
        },
        callbacks: {
          onError: (error) => console.error(error),
          onReady: () => { },
        },
      }
    );
  };
  window.checkoutButton = renderComponent(bricksBuilder);
}

// Handle price update
function updatePrice() {
  let quantity = quantityInput.value;
  let unitPrice = unitPriceElement.innerText;
  let amount = parseInt(unitPrice) * parseInt(quantity);

  cartTotal.innerText = "$" + amount;
  summaryPrice.innerText = "$" + unitPrice;
  summaryQuantity.innerText = quantity;
  summaryTotal.innerText = "$" + amount;
}

quantityInput.addEventListener("change", updatePrice);
updatePrice();

// Go back
goBackBtn.addEventListener("click", function () {
  paymentSection.classList.add("hidden");
  shoppingCartSection.classList.remove("hidden");
  checkoutBtn.disabled = false;
});
