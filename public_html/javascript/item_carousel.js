'use strict';

const carousel = document.querySelector('#carouselProducts');

import {
    createBootstrapCard,
    createElementWithClass,
} from './modules/elements.js';

async function getProducts() {
    try {
        const response = await fetch('/api/get_products.php', {
            method: 'GET',
        });
        if (!response.ok) {
            throw new Error(`Response status: ${response.status}`);
        }
        const results = await response.json();
        const randomItems = getRandomItems(results, 12);
        // TODO FIX ROW COL
        let count = 0;
        let carouselItemCount = 0;
        let carouselItemDiv, rowDiv;
        for (const item of randomItems) {
            if (carouselItemCount === 0) {
                carouselItemDiv = createElementWithClass(
                    'div',
                    'carousel-item',
                );
                if (count === 0) {
                    carouselItemDiv.classList.add('active');
                }
                rowDiv = createElementWithClass('div', 'row');
                carouselItemDiv.appendChild(rowDiv);
                carousel.appendChild(carouselItemDiv);
            }
            carouselItemCount++;
            count++;
            const card = createBootstrapCard(
                item['product_name'],
                item['product_price'],
                item['img_url'],
                item['id'],
            );
            card.className = 'col-12 col-md-3';
            card.querySelector('img').className = 'carousel-card-img';
            rowDiv.appendChild(card);

            if (carouselItemCount >= 4) {
                carouselItemCount = 0;
            }
        }
    } catch (error) {
        console.error(error.message);
    }
}

getProducts();

function getRandomItems(results, amount) {
    const items = [];
    for (let i = 0; i < amount; i++) {
        const randomIndex = Math.floor(Math.random() * results.length);
        items.push(results[randomIndex]);
    }
    return items;
}
