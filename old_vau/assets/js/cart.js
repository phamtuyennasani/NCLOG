class Cart {
	constructor(options) {
		this.wrapper = document.querySelector('body');
		this.base_url = options?.url || '';
		this.CountCart = document.querySelector('.count-cart');
		this.init();
	}

	init() {
		window.addEventListener('load', () => {
			this.showPrice();
		});

		this.wrapper.addEventListener('click', (e) => {
			if (e.target.closest('.addcart:not(.block_purchase)')) {
				this.addCart(e.target.closest('.addcart:not(.block_purchase)'));
			} else if (e.target.matches('.quantity-pro-detail span')) {
				this.numberCart(e.target);
			} else if (e.target.matches('.counter-procart')) {
				this.numberForm(e.target);
			} else if (e.target.closest('.del-procart')) {
				this.deleteCart(e.target.closest('.del-procart'));
			} else if (e.target.closest('.payments-label')) {
				this.ShowPayments(e.target.closest('.payments-label'));
			} else if (e.target.closest('.properties.active')) {
				this.showPrice();
			}
		});

		this.wrapper.addEventListener('change', (e) => {
			if (e.target.closest('.select-city-cart')) {
				this.getDistrict(e.target.closest('.select-city-cart'));
			} else if (e.target.matches('.select-district-cart')) {
				this.getWard(e.target.closest('.select-district-cart'));
			}
		});

		this.wrapper.addEventListener('submit', (e) => {
			if (e.target.matches('.form-cart')) {
				this.submitCart(e);
			}
		});
	}

	showPrice() {
		if ($('.properties').length) {
			const id_product = this.wrapper.querySelector('.properties.active').getAttribute('data-product');
			const id_properties = this.wrapper.querySelector('.properties.active').getAttribute('data-id');
			var form_data = new FormData();
			form_data.append('id_product', id_product);
			form_data.append('id_properties', id_properties);

			fetch(this.base_url + 'cart/show-price', {
				method: 'POST',
				body: form_data
			})
				.then((response) => response.json())
				.then((result) => {
					this.wrapper.querySelector('.price-new-pro-detail').innerHTML = result.priceNew;
					this.wrapper.querySelector('.price-old-pro-detail').innerHTML = result.priceOld;
				});
		}
	}

	submitCart(e) {
		e.preventDefault();
		const form = e.target;
		const formData = new FormData(form);
		holdonOpen();
		fetch(this.base_url + 'cart/send-to-cart', {
			method: 'POST',
			body: formData
		}).then((response) => response.json()).then((result) => { });
	}

	getDistrict(target) {
		const selectCity = document.querySelector('.select-city-cart');
		const selectDistrict = document.querySelector('.select-district-cart');
		const id = selectCity.value;
		holdonOpen();
		var form_data = new FormData();
		form_data.append('id', id);
		fetch(this.base_url + 'cart/get-district', {
			method: 'POST',
			body: form_data
		})
			.then((response) => response.json())
			.then((result) => {
				if (result.districts) {
					this.populateSelect(result.districts, selectDistrict);
				}
				holdonClose();
			});
	}

	getWard(target) {
		const selectCity = document.querySelector('.select-district-cart');
		const selectDistrict = document.querySelector('.select-ward-cart');
		const id = selectCity.value;
		holdonOpen();
		var form_data = new FormData();
		form_data.append('id', id);
		fetch(this.base_url + 'cart/get-ward', {
			method: 'POST',
			body: form_data
		})
			.then((response) => response.json())
			.then((result) => {
				if (result.wards) {
					this.populateSelect(result.wards, selectDistrict);
				}
				holdonClose();
			});
	}

	addCart(target) {
		const id = parseInt(target.getAttribute('data-id'), 10); // Chuyển đổi id sang số nguyên
		const properties = [];
		this.wrapper.querySelectorAll('.properties.active').forEach((v, k) => {
			properties.push(v.getAttribute('data-id'));
		});

		const action = target.getAttribute('data-action');
		const quantity = this.wrapper.querySelector('.qty-pro') ? parseInt(this.wrapper.querySelector('.qty-pro').value, 10) : 1;
		holdonOpen();
		var form_data = new FormData();
		form_data.append('id', id);
		form_data.append('quantity', quantity);
		form_data.append('properties', JSON.stringify(properties));
		form_data.append('csrf_token', CSRF_TOKEN);

		fetch(this.base_url + 'cart/add-to-cart', {
			method: 'POST',
			body: form_data
		})
			.then((response) => response.json())
			.then((result) => {
				if (action == 'addnow') {
					$('.count-cart').html(result.max);
					swal_notifyDialog('Thêm giỏ hàng thành công.', 'success');
				} else {
					window.location.href = CART_URL['PAGE_CART'];
				}
				holdonClose();
			});
	}

	deleteCart(target) {
		const parentElement = document.querySelector('.form-cart');
		const rowId = target.getAttribute('data-rowId');
		var form_data = new FormData();
		form_data.append('rowId', rowId);
		holdonOpen();
		fetch(this.base_url + 'cart/delete-to-cart', {
			method: 'POST',
			body: form_data
		}).then((response) => response.json()).then((result) => {
			if (result.max) {
				$('.count-cart').html(result.max);
				this.wrapper.querySelector('.load-price-subtotal').innerHTML = result.tempText;
				this.wrapper.querySelector('.load-price-total').innerHTML = result.totalText;
				parentElement.querySelector('.procart-' + rowId)?.remove();
				swal_notifyDialog('Xóa sản phẩm thành công.', 'success');
            } else {
                $(".wrap-cart").html(
					`<div class="cart__empty-wrap">
                        <h1 class="cart__empty-text">Giỏ hàng của bạn đang trống</h1>
                        <a href="san-pham" class="cart__empty-button">Tiếp tục mua sắm</a>
                    </div>`
                );
            }
			holdonClose();
		});
	}

	ShowPayments(target) {
		//const element = target.parentNode;
		const element = target.closest('.payments-cart');
		if (element) {
			document.querySelectorAll('.payments-info').forEach((el) => el.classList.remove('active'));
			element.querySelector('.payments-info').classList.add('active');
		}
	}

	numberCart(target) {
		const text = target.innerHTML;
		const num = document.querySelector('.qty-pro').value;
		if (text == '-') {
			const inputElement = document.querySelector('.qty-pro');
			if (num > 1) {
				inputElement.value = parseInt(num, 10) - 1;
			} else {
				inputElement.value = 1;
			}
		} else {
			const inputElement = document.querySelector('.qty-pro');
			inputElement.value = parseInt(num, 10) + 1;
		}
	}

	numberForm(target) {
		const text = target.innerHTML;
		const inputElement = target.parentNode.querySelector('.quantity-counter-procart .quantity-procat');
		const num = inputElement.value ?? 0;
		const rowId = inputElement.getAttribute('data-rowId');
		
		if (target.querySelector('.counter-procart-minus')) {
			if (num > 1) {
				inputElement.value = parseInt(num, 10) - 1;
			} else {
				inputElement.value = 1;
			}
		} else if (target.querySelector('.counter-procart-plus')) {
			inputElement.value = parseInt(num, 10) + 1;
		}

		var form_data = new FormData();
		form_data.append('quantity', inputElement.value);
		form_data.append('rowId', rowId);

		fetch(this.base_url + 'cart/update-to-number', {
			method: 'POST',
			body: form_data
		}).then((response) => response.json()).then((result) => {
			if (result.max) {
				$('.count-cart').html(result.max);
				this.wrapper.querySelectorAll('.load-price-new-' + rowId)?.forEach((v, k) => {
					v.innerHTML = result.salePrice;
				});
				this.wrapper.querySelectorAll('.load-price-' + rowId).forEach((v, k) => {
					v.innerHTML = result.regularPrice;
				});
				this.wrapper.querySelector('.load-price-subtotal').innerHTML = result.tempText;
				this.wrapper.querySelector('.load-price-total').innerHTML = result.totalText;
				// showNotify('Câp nhật thành công.', 'Thông báo', 'success');
			} else {
				swal_notifyDialog('Cập nhật thất bại.', 'Thông báo', 'error');
			}
			holdonClose();
		});
	}

	populateSelect(optionsArray = [], selectElement = '') {
		selectElement.innerHTML = '';
		optionsArray.forEach((optionText) => {
			const optionElement = document.createElement('option');
			optionElement.textContent = optionText.namevi;
			optionElement.value = optionText.id;
			selectElement.appendChild(optionElement);
		});
	}
}
