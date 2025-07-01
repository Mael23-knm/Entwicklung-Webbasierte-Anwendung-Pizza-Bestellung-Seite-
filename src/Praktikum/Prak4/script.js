class Cart {
    constructor(price = 0, pizzas = []) {
        this.price = price;
        this.pizzas = pizzas;
    }

    addToCart(pizza) {
        const existingPizza = this.pizzas.find(p => p.id === pizza.id);
        if (existingPizza){
            existingPizza.amount += 1;
        } else {
            this.pizzas.push(pizza);
        }
        this.updateTotalPrice();
        updateSelectBox();
    }

    removeFromCart(pizza) {
        const existingPizza = this.pizzas.find(p => p.id === pizza.id);
        if (existingPizza){
            existingPizza.amount -= 1;
            if (existingPizza.amount <= 0) {
                this.pizzas.splice(this.pizzas.indexOf(existingPizza), 1);
            }
        } else {
            alert("Cannot remove a pizza that is not in the Cart")
        }
        this.updateTotalPrice();
        updateSelectBox();
    }

    updateTotalPrice() {
        const totalPrice = this.calculatePrice();
        writeTotalPrice(totalPrice);
        updateOrderButtonState();
    }

    calculatePrice() {
        let sum = 0;
        for (let i = 0; i < this.pizzas.length; i++){
            sum += this.pizzas[i].amount * this.pizzas[i].price;
        }
        this.price = sum;
        return sum.toFixed(2);
    }

    clearCart() {
        this.pizzas = [];
        this.price = 0;
        writeTotalPrice(0);
        updateSelectBox();
        updateOrderButtonState();
    }
}

class Pizza {
    constructor(id, name, price, amount = 1) {
        this.id = id;
        this.name = name;
        this.price = price;
        this.amount = amount;
    }
}

let cart = new Cart();

document.addEventListener('DOMContentLoaded', function() {
    // Gets all necessary data from a clicked Pizza
    const pizzaImages = document.getElementsByClassName('responsive-image');
    for (let pizzaImage of pizzaImages) {
        pizzaImage.addEventListener('click', function(){
            const pizzaId = pizzaImage.getAttribute('id');
            const pizzaName = pizzaImage.getAttribute('data-pizza-name');
            const pizzaPrice = parseFloat(pizzaImage.getAttribute('data-pizza-price'));
            const pizza = new Pizza(pizzaId, pizzaName, pizzaPrice);
            
            cart.addToCart(pizza);
        });
    }

    // Deactivates button if no address is written
    const addressInput = document.querySelector('input[name="adresse"]');
    if (addressInput !== null) {
        addressInput.addEventListener('input', function() {
        updateOrderButtonState();
        });
    }

    // Alle Löschen
    document.querySelector('input[type="reset"]').addEventListener('click', function() {
        "use strict";
        cart.clearCart();
    });

    // Auswahl Löschen
    document.getElementById("removeSelected").addEventListener("click", function() {
        "use strict";
        const selectBox = document.querySelector('select[name="selectedPizzas[]"]');
        const selectedOptions = Array.from(selectBox.selectedOptions);
    
        selectedOptions.forEach(option => {
            const name = option.textContent;
            let pizzaToRemove = cart.pizzas.find(p => p.name === name);
            if (pizzaToRemove) {
                cart.removeFromCart(pizzaToRemove);
            }
        });
    });

    // Select all Pizzas before submitting
    document.querySelector('form').addEventListener('submit', function(event) {
        "use strict";
        const selectBox = document.querySelector('select[name="selectedPizzas[]"]');
        for (let i = 0; i < selectBox.options.length; i++) {
            selectBox.options[i].selected = true;
        }
    });
});

// Update displayed price on the Bestellung-Page
function writeTotalPrice(totalPrice) {
    document.getElementById('totalPrice').innerText = `${totalPrice} €`;
    document.getElementById('hiddenTotalPrice').value = totalPrice;
}

// Checks if Address is available and pizzas were selected
function updateOrderButtonState(){
    const orderButton = document.querySelector('input[type="submit"]');
    const addressInput = document.querySelector('input[name="adresse"]');
    const hasPizzas = cart.pizzas.length > 0;
    const addressFilled = addressInput.value.trim() !== '';

    orderButton.disabled = !(hasPizzas && addressFilled);
}

// Add/Remove pizzas from Select-Box
function updateSelectBox() {
    "use strict";
    const selectBox = document.querySelector('select[name="selectedPizzas[]"]');

    while (selectBox.firstChild) {
        selectBox.removeChild(selectBox.firstChild);
    }

    cart.pizzas.forEach(pizza => {
        for (let i = 0; i < pizza.amount; i++) {
            const option = document.createElement('option');
            option.value = pizza.id;
            option.textContent = pizza.name;
            selectBox.appendChild(option);
        }
    });
}