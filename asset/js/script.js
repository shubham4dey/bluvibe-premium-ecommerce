// ==================== DATA ====================
        const products = [
            { id: 'p1', name: 'Classic Leather Jacket', brand: 'Urban Edge', price: 189.99, oldPrice: 299.99, image: 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop', rating: 4.8, reviews: 124, badge: 'sale', category: ['sale', 'best'], colors: ['#000','#8B4513','#808080'], desc: 'Premium genuine leather jacket with a classic design. Perfect for any occasion.' },
            { id: 'p2', name: 'Wireless Earbuds Pro', brand: 'SoundMax', price: 79.99, oldPrice: 129.99, image: 'https://images.unsplash.com/photo-1590658268037-6bf12f032f55?w=600&h=600&fit=crop', rating: 4.9, reviews: 256, badge: 'hot', category: ['best', 'featured'], colors: ['#000','#fff'], desc: 'Crystal clear sound with active noise cancellation and 24-hour battery life.' },
            { id: 'p3', name: 'Designer Sunglasses', brand: 'VisionLux', price: 149.99, oldPrice: null, image: 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=600&h=600&fit=crop', rating: 4.7, reviews: 89, badge: 'new', category: ['new', 'featured'], colors: ['#000','#8B4513','#FFD700'], desc: 'UV400 protection with polarized lenses. Italian craftsmanship at its finest.' },
            { id: 'p4', name: 'Premium Sneakers', brand: 'StepElite', price: 129.99, oldPrice: 199.99, image: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop', rating: 4.6, reviews: 312, badge: 'sale', category: ['sale', 'best'], colors: ['#e91e63','#000','#fff','#2196f3'], desc: 'Lightweight and comfortable sneakers with premium cushioning technology.' },
            { id: 'p5', name: 'Smart Watch Ultra', brand: 'TechTime', price: 249.99, oldPrice: 399.99, image: 'https://images.unsplash.com/photo-1546868871-af0de0ae72be?w=600&h=600&fit=crop', rating: 4.9, reviews: 445, badge: 'hot', category: ['best', 'featured'], colors: ['#000','#C0C0C0','#FFD700'], desc: 'Advanced health monitoring, GPS tracking, and 7-day battery life.' },
            { id: 'p6', name: 'Silk Evening Dress', brand: 'Elegance', price: 199.99, oldPrice: null, image: 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&h=600&fit=crop', rating: 4.8, reviews: 67, badge: 'new', category: ['new', 'featured'], colors: ['#e91e63','#000','#800020'], desc: 'Luxurious silk dress perfect for evening events and special occasions.' },
            { id: 'p7', name: 'Canvas Backpack', brand: 'TrailPro', price: 69.99, oldPrice: 99.99, image: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600&h=600&fit=crop', rating: 4.5, reviews: 178, badge: 'sale', category: ['sale'], colors: ['#8B4513','#000','#4a6741'], desc: 'Durable canvas backpack with laptop compartment and multiple pockets.' },
            { id: 'p8', name: 'Minimalist Watch', brand: 'TimeCraft', price: 159.99, oldPrice: null, image: 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600&h=600&fit=crop', rating: 4.7, reviews: 203, badge: 'limited', category: ['new', 'featured'], colors: ['#000','#C0C0C0','#FFD700'], desc: 'Swiss-made minimalist watch with sapphire crystal glass.' },
        ];

        const moreProducts = [
            { id: 'p9', name: 'Denim Jacket Vintage', brand: 'RetroStyle', price: 119.99, oldPrice: 179.99, image: 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=600&h=600&fit=crop', rating: 4.6, reviews: 95, badge: 'sale', category: ['sale', 'new'], colors: ['#4169E1','#87CEEB'], desc: 'Classic vintage denim jacket with modern fit.' },
            { id: 'p10', name: 'Leather Wallet', brand: 'CraftedGoods', price: 49.99, oldPrice: null, image: 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=600&h=600&fit=crop', rating: 4.8, reviews: 340, badge: 'best', category: ['best'], colors: ['#000','#8B4513'], desc: 'Handcrafted genuine leather wallet with RFID protection.' },
            { id: 'p11', name: 'Running Shoes Elite', brand: 'SpeedMax', price: 159.99, oldPrice: 219.99, image: 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=600&h=600&fit=crop', rating: 4.7, reviews: 267, badge: 'hot', category: ['sale', 'best'], colors: ['#000','#ff6f00','#2196f3'], desc: 'Professional running shoes with advanced cushioning system.' },
            { id: 'p12', name: 'Cashmere Scarf', brand: 'LuxeWrap', price: 89.99, oldPrice: null, image: 'https://images.unsplash.com/photo-1520903920243-00d872a2d1c9?w=600&h=600&fit=crop', rating: 4.9, reviews: 78, badge: 'new', category: ['new', 'featured'], colors: ['#808080','#e91e63','#000'], desc: '100% pure cashmere scarf, incredibly soft and warm.' },
        ];

        let cart = [];
        let wishlist = [];
        let currentSlide = 0;
        let qvQty = 1;
        let qvProduct = null;

        // ==================== PRELOADER ====================
        window.addEventListener('load', () => {
            setTimeout(() => {
                document.getElementById('preloader').classList.add('hidden');
            }, 800);
        });

        // ==================== NAVBAR SCROLL ====================
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar-main');
            const backToTop = document.getElementById('backToTop');

            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            if (window.scrollY > 500) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        // ==================== HERO SLIDER ====================
        const slides = [
            { bg: 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&h=900&fit=crop', subtitle: 'New Collection 2026', title: 'Discover Your Perfect Style', desc: 'Explore our premium collection of fashion, electronics & lifestyle products.', price: 'From $29.99', oldPrice: '$99.99' },
            { bg: 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=1600&h=900&fit=crop', subtitle: 'Summer Sale 2026', title: 'Up to 70% Off Everything', desc: 'Don\'t miss our biggest sale of the year. Limited time only!', price: 'From $9.99', oldPrice: '$79.99' },
            { bg: 'https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=1600&h=900&fit=crop', subtitle: 'Premium Quality', title: 'Elevate Your Lifestyle', desc: 'Curated collections from the world\'s best brands.', price: 'From $49.99', oldPrice: '$149.99' }
        ];

        function updateSlide() {
            const slide = document.getElementById('heroSlide');
            slide.style.backgroundImage = `url('${slides[currentSlide].bg}')`;
            slide.querySelector('.hero-content').classList.remove('animate__fadeInUp');
            void slide.querySelector('.hero-content').offsetWidth;
            slide.querySelector('.hero-content').classList.add('animate__fadeInUp');
            slide.querySelector('.subtitle').textContent = slides[currentSlide].subtitle;
            slide.querySelector('h1').textContent = slides[currentSlide].title;
            slide.querySelector('p').textContent = slides[currentSlide].desc;
            slide.querySelector('.price-tag').innerHTML = `${slides[currentSlide].price} <span class="old-price">${slides[currentSlide].oldPrice}</span>`;

            document.querySelectorAll('.slider-dot').forEach((dot, i) => {
                dot.classList.toggle('active', i === currentSlide);
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            updateSlide();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            updateSlide();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateSlide();
        }

        setInterval(nextSlide, 5000);

        // ==================== RENDER PRODUCTS ====================
        function renderProducts(productList, container) {
            productList.forEach(p => {
                const discount = p.oldPrice ? Math.round((1 - p.price / p.oldPrice) * 100) : 0;
                const badgeClass = p.badge === 'sale' ? 'badge-sale' : p.badge === 'new' ? 'badge-new' : p.badge === 'hot' ? 'badge-hot' : 'badge-limited';
                const badgeText = p.badge === 'sale' ? `${discount}% OFF` : p.badge === 'new' ? 'NEW' : p.badge === 'hot' ? 'HOT' : 'LIMITED';
                const isWishlisted = wishlist.some(w => w.id === p.id);

                const card = document.createElement('div');
                card.className = 'col-6 col-md-4 col-lg-3';
                card.innerHTML = `
                    <div class="product-card" data-category="${p.category.join(',')}" data-id="${p.id}">
                        <div class="product-image">
                            <img src="${p.image}" alt="${p.name}" loading="lazy">
                            <span class="product-badge ${badgeClass}">${badgeText}</span>
                            <div class="product-actions">
                                <button class="action-btn ${isWishlisted ? 'wishlisted' : ''}" onclick="toggleWishlistItem('${p.id}')" title="Wishlist">
                                    <i class="bi bi-heart${isWishlisted ? '-fill' : ''}"></i>
                                </button>
                                <button class="action-btn" onclick="quickView('${p.id}')" title="Quick View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="action-btn" onclick="shareProduct('${p.name}')" title="Share">
                                    <i class="bi bi-share"></i>
                                </button>
                            </div>
                            <button class="quick-add" onclick="addToCart(${JSON.stringify(p).replace(/"/g, '&quot;')})">
                                <i class="bi bi-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                        <div class="product-info">
                            <div class="brand">${p.brand}</div>
                            <h5>${p.name}</h5>
                            <div class="rating">
                                ${generateStars(p.rating)}
                                <span class="count">(${p.reviews})</span>
                            </div>
                            <div class="price">
                                $${p.price.toFixed(2)}
                                ${p.oldPrice ? `<span class="old">$${p.oldPrice.toFixed(2)}</span>` : ''}
                                ${discount > 0 ? `<span class="discount">-${discount}%</span>` : ''}
                            </div>
                            <div class="product-colors">
                                ${p.colors.map((c, i) => `<div class="color-dot ${i === 0 ? 'active' : ''}" style="background:${c}" onclick="selectColor(this)"></div>`).join('')}
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function generateStars(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= Math.floor(rating)) {
                    stars += '<i class="bi bi-star-fill"></i>';
                } else if (i - rating < 1) {
                    stars += '<i class="bi bi-star-half"></i>';
                } else {
                    stars += '<i class="bi bi-star"></i>';
                }
            }
            return stars;
        }

        // Initialize products
        const productsGrid = document.getElementById('productsGrid');
        renderProducts(products, productsGrid);

        // ==================== PRODUCT TABS ====================
        document.querySelectorAll('#productTabs .nav-link').forEach(tab => {
            tab.addEventListener('click', (e) => {
                e.preventDefault();
                document.querySelectorAll('#productTabs .nav-link').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const filter = tab.dataset.filter;
                const cards = document.querySelectorAll('.product-card');
                cards.forEach(card => {
                    if (filter === 'all' || card.dataset.category.includes(filter)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // ==================== LOAD MORE ====================
        function loadMoreProducts() {
            const btn = document.getElementById('loadMoreBtn');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
            btn.disabled = true;

            setTimeout(() => {
                renderProducts(moreProducts, productsGrid);
                btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>All Products Loaded';
                btn.classList.remove('btn-premium');
                btn.style.background = 'var(--success)';
            }, 1000);
        }

        // ==================== CART ====================
        function addToCart(product) {
            const existing = cart.find(item => item.id === product.id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ ...product, qty: 1 });
            }
            updateCart();
            showToast('Added to Cart', `${product.name} has been added to your cart.`);
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            updateCart();
        }

        function updateCartQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) {
                    removeFromCart(id);
                    return;
                }
            }
            updateCart();
        }

        function updateCart() {
            const cartItems = document.getElementById('cartItems');
            const cartEmpty = document.getElementById('cartEmpty');
            const cartFooter = document.getElementById('cartFooter');
            const cartCount = document.getElementById('cartCount');
            const cartItemCount = document.getElementById('cartItemCount');
            const cartTotal = document.getElementById('cartTotal');

            const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

            cartCount.textContent = totalItems;
            cartItemCount.textContent = totalItems;

            if (cart.length === 0) {
                cartEmpty.style.display = 'block';
                cartFooter.style.display = 'none';
                // Remove all cart item elements
                const items = cartItems.querySelectorAll('.cart-item');
                items.forEach(i => i.remove());
            } else {
                cartEmpty.style.display = 'none';
                cartFooter.style.display = 'block';

                // Clear existing items
                const existingItems = cartItems.querySelectorAll('.cart-item');
                existingItems.forEach(i => i.remove());

                cart.forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'cart-item';
                    div.innerHTML = `
                        <img src="${item.image}" alt="${item.name}">
                        <div class="cart-item-info">
                            <h6>${item.name}</h6>
                            <div class="cart-item-price">$${(item.price * item.qty).toFixed(2)}</div>
                            <div class="cart-item-qty">
                                <button onclick="updateCartQty('${item.id}', -1)">−</button>
                                <span>${item.qty}</span>
                                <button onclick="updateCartQty('${item.id}', 1)">+</button>
                            </div>
                        </div>
                        <button class="remove-item" onclick="removeFromCart('${item.id}')"><i class="bi bi-trash3"></i></button>
                    `;
                    cartItems.appendChild(div);
                });
            }

            cartTotal.textContent = `$${totalPrice.toFixed(2)}`;
        }

        function toggleCart() {
            document.getElementById('cartSidebar').classList.toggle('active');
            document.getElementById('cartOverlay').classList.toggle('active');
            document.body.style.overflow = document.getElementById('cartSidebar').classList.contains('active') ? 'hidden' : '';
        }

        // ==================== WISHLIST ====================
        function toggleWishlistItem(id) {
            const product = [...products, ...moreProducts].find(p => p.id === id);
            if (!product) return;

            const index = wishlist.findIndex(w => w.id === id);
            if (index > -1) {
                wishlist.splice(index, 1);
                showToast('Removed from Wishlist', `${product.name} removed.`);
            } else {
                wishlist.push(product);
                showToast('Added to Wishlist', `${product.name} saved to wishlist.`);
            }

            updateWishlist();
            // Update product card wishlist buttons
            document.querySelectorAll('.product-card').forEach(card => {
                if (card.dataset.id === id) {
                    const btn = card.querySelector('.product-actions .action-btn');
                    const isWishlisted = wishlist.some(w => w.id === id);
                    btn.classList.toggle('wishlisted', isWishlisted);
                    btn.innerHTML = `<i class="bi bi-heart${isWishlisted ? '-fill' : ''}"></i>`;
                }
            });
        }

        function updateWishlist() {
            document.getElementById('wishlistCount').textContent = wishlist.length;
            document.getElementById('wishlistItemCount').textContent = wishlist.length;

            const wishlistItems = document.getElementById('wishlistItems');
            const wishlistEmpty = document.getElementById('wishlistEmpty');

            if (wishlist.length === 0) {
                wishlistEmpty.style.display = 'block';
                const items = wishlistItems.querySelectorAll('.cart-item');
                items.forEach(i => i.remove());
            } else {
                wishlistEmpty.style.display = 'none';
                const existingItems = wishlistItems.querySelectorAll('.cart-item');
                existingItems.forEach(i => i.remove());

                wishlist.forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'cart-item';
                    div.innerHTML = `
                        <img src="${item.image}" alt="${item.name}">
                        <div class="cart-item-info">
                            <h6>${item.name}</h6>
                            <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                        </div>
                        <button class="remove-item" onclick="toggleWishlistItem('${item.id}')"><i class="bi bi-trash3"></i></button>
                    `;
                    wishlistItems.appendChild(div);
                });
            }
        }

        function toggleWishlist() {
            document.getElementById('wishlistSidebar').classList.toggle('active');
            document.getElementById('wishlistOverlay').classList.toggle('active');
            document.body.style.overflow = document.getElementById('wishlistSidebar').classList.contains('active') ? 'hidden' : '';
        }

        // ==================== QUICK VIEW ====================
        function quickView(id) {
            const product = [...products, ...moreProducts].find(p => p.id === id);
            if (!product) return;

            qvProduct = product;
            qvQty = 1;

            document.getElementById('qvImage').src = product.image;
            document.getElementById('qvBrand').textContent = product.brand;
            document.getElementById('qvName').textContent = product.name;
            document.getElementById('qvRating').innerHTML = generateStars(product.rating) + ` <span style="color:var(--gray);font-size:0.85rem">(${product.reviews} reviews)</span>`;
            document.getElementById('qvPrice').textContent = `$${product.price.toFixed(2)}`;
            document.getElementById('qvOldPrice').textContent = product.oldPrice ? `$${product.oldPrice.toFixed(2)}` : '';
            document.getElementById('qvDesc').textContent = product.desc;
            document.getElementById('qvQty').textContent = '1';

            document.getElementById('qvAddToCart').onclick = () => {
                const productToAdd = { ...qvProduct, qty: qvQty };
                for (let i = 0; i < qvQty; i++) {
                    addToCart(qvProduct);
                }
                bootstrap.Modal.getInstance(document.getElementById('quickViewModal')).hide();
            };

            new bootstrap.Modal(document.getElementById('quickViewModal')).show();
        }

        function changeQVQty(delta) {
            qvQty = Math.max(1, qvQty + delta);
            document.getElementById('qvQty').textContent = qvQty;
        }

        // ==================== SIZE & COLOR SELECTORS ====================
        function selectSize(btn) {
            btn.parentElement.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        function selectColor(dot) {
            dot.parentElement.querySelectorAll('.color-dot').forEach(d => d.classList.remove('active'));
            dot.classList.add('active');
        }

        // ==================== SHARE ====================
        function shareProduct(name) {
            if (navigator.share) {
                navigator.share({ title: name, text: `Check out ${name} on SHOPVIBE!`, url: window.location.href });
            } else {
                showToast('Link Copied!', 'Product link copied to clipboard.');
            }
        }

        // ==================== TOAST NOTIFICATION ====================
        function showToast(title, message) {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'custom-toast';
            toast.innerHTML = `
                <i class="bi bi-check-circle-fill"></i>
                <div class="toast-content">
                    <h6>${title}</h6>
                    <p>${message}</p>
                </div>
            `;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100px)';
                toast.style.transition = '0.4s ease';
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        }

        // ==================== COUNTDOWN ====================
        function updateCountdown() {
            const now = new Date();
            const end = new Date();
            end.setDate(end.getDate() + 2);
            end.setHours(23, 59, 59);

            const diff = end - now;
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();

        // ==================== NEWSLETTER ====================
        function subscribeNewsletter(e) {
            e.preventDefault();
            const input = e.target.querySelector('input');
            showToast('Subscribed! 🎉', `Welcome aboard! Check ${input.value} for your 15% off code.`);
            input.value = '';
        }

        // ==================== AUTH ====================
        function handleLogin(e) {
            e.preventDefault();
            showToast('Login Successful! 👋', 'Welcome back to SHOPVIBE!');
            bootstrap.Modal.getInstance(document.getElementById('authModal')).hide();
        }

        function handleRegister(e) {
            e.preventDefault();
            showToast('Account Created! 🎉', 'Welcome to SHOPVIBE! Enjoy shopping.');
            bootstrap.Modal.getInstance(document.getElementById('authModal')).hide();
        }

        // ==================== CHECKOUT ====================
        function checkout() {
            if (cart.length === 0) return;
            const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            showToast('Checkout Started! 🛍️', `Order total: $${total.toFixed(2)}. Redirecting to payment...`);
            toggleCart();
        }

        // ==================== SCROLL TO SHOP ====================
        function scrollToShop() {
            document.getElementById('shop').scrollIntoView({ behavior: 'smooth' });
        }

        // ==================== SEARCH ====================
        document.getElementById('searchInput').addEventListener('input', function() {
            const query = this.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                const name = card.querySelector('h5').textContent.toLowerCase();
                const brand = card.querySelector('.brand').textContent.toLowerCase();
                if (name.includes(query) || brand.includes(query) || query === '') {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // ==================== INTERSECTION OBSERVER ====================
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__fadeInUp');
                    entry.target.style.opacity = '1';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.feature-item, .category-card, .testimonial-card').forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });
        // PRODUCT COLOR CHANGE

document.addEventListener("DOMContentLoaded", function () {

    const colorDots = document.querySelectorAll(".color-dot");

    colorDots.forEach(dot => {

        dot.addEventListener("click", function () {

            // remove active class
            this.parentElement.querySelectorAll(".color-dot")
                .forEach(d => d.classList.remove("active"));

            // add active class
            this.classList.add("active");

            // get new image
            const newImage = this.getAttribute("data-image");

            // find current product card
            const productCard = this.closest(".product-card");

            // find image
            const productImage = productCard.querySelector(".main-product-image");

            // change image
            productImage.src = newImage;
        });

    });

});
