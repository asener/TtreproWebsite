import requests
import json

# Authentication
url = 'https://ttrepro.nl/rest/V1/integration/admin/token'
data = {'username': 'alisener', 'password': 'utHzGWEsM7TDtTYV'}
response = requests.post(url, json=data)
token = response.json()
print(token)

# Prepare Order Data
order_data = {
    "entity": {
        "base_currency_code": "EUR",
        "base_discount_amount": 0,
        "base_grand_total": 50,
        "base_shipping_amount": 5,
        "base_shipping_discount_amount": 0,
        "base_shipping_incl_tax": 5,
        "base_shipping_tax_amount": 0,
        "base_subtotal": 45,
        "base_subtotal_incl_tax": 45,
        "base_tax_amount": 0,
        "base_total_due": 50,
        "base_total_paid": 50,
        "base_total_refunded": 0,
        "billing_address_id": 2489,
        "customer_email": "asener1980@gmail.com",
        "customer_firstname": "John",
        "customer_lastname": "Doe",
        "discount_amount": 0,
        "global_currency_code": "EUR",
        "grand_total": 50,
        "order_currency_code": "EUR",
        "shipping_address_id": 2489,
        "shipping_amount": 5,
        "shipping_description": "Flat Rate - Fixed",
        "shipping_discount_amount": 0,
        "shipping_incl_tax": 5,
        "shipping_tax_amount": 0,
        "state": "new",
        "status": "pending",
        "store_currency_code": "EUR",
        "store_id": 19,
        "store_name": "Main Website",
        "subtotal": 45,
        "subtotal_incl_tax": 45,
        "tax_amount": 0,
        "total_due": 50,
        "total_paid": 50,
        "total_refunded": 0,
        "items": [
            {
                "base_price": 10,
                "base_price_incl_tax": 10,
                "base_row_total": 20,
                "base_row_total_incl_tax": 20,
                "name": "Product 1",
                "price": 10,
                "price_incl_tax": 10,
                "product_id": 2456,
                "qty_ordered": 2,
                "row_total": 20,
                "row_total_incl_tax": 20,
                "sku": "Grondpen met rotator",
                "tax_amount": 0,
                "tax_percent": 0,
                "discount_amount": 0,
                "discount_percent": 0
            }
        ]
    }
}

# Make API Request
order_url = 'https://ttrepro.nl/rest/V1/orders'
headers = {'Authorization': 'Bearer ' + token}
response = requests.post(order_url, headers=headers, json=order_data)

print(response.json())
