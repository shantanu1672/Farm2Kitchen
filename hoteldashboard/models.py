from django.db import models
from django.contrib.auth.models import User

# --- 1. PROFILES ---
class Hotel(models.Model):
    user = models.OneToOneField(User, on_delete=models.CASCADE)
    hotel_name = models.CharField(max_length=255)
    address = models.TextField()
    contact_number = models.CharField(max_length=15)
    def __str__(self): return self.hotel_name

class Farmer(models.Model):
    user = models.OneToOneField(User, on_delete=models.CASCADE)
    farm_name = models.CharField(max_length=255)
    location = models.CharField(max_length=255)
    def __str__(self): return self.farm_name

# --- 2. GOODS ---
class Produce(models.Model):
    farmer = models.ForeignKey(Farmer, on_delete=models.CASCADE)
    item_name = models.CharField(max_length=100)
    price_per_kg = models.DecimalField(max_digits=10, decimal_places=2)
    stock_qty = models.DecimalField(max_digits=10, decimal_places=2)
    def __str__(self): return self.item_name

# --- 3. CART ---
class CartItem(models.Model):
    hotel = models.ForeignKey(Hotel, on_delete=models.CASCADE)
    produce = models.ForeignKey(Produce, on_delete=models.CASCADE)
    quantity = models.DecimalField(max_digits=10, decimal_places=2)

# --- 4. ORDER & ORDER ITEMS ---
class Order(models.Model):
    hotel = models.ForeignKey(Hotel, on_delete=models.CASCADE)
    farmer = models.ForeignKey(Farmer, on_delete=models.CASCADE)
    total_price = models.DecimalField(max_digits=12, decimal_places=2)
    status = models.CharField(max_length=20, default='Pending') 
    created_at = models.DateTimeField(auto_now_add=True)
    def __str__(self): return f"Order {self.id}"

# ADD THIS PART - This was missing and caused the error
class OrderItem(models.Model):
    order = models.ForeignKey(Order, on_delete=models.CASCADE, related_name='items')
    produce = models.ForeignKey(Produce, on_delete=models.SET_NULL, null=True)
    item_name = models.CharField(max_length=100)
    quantity = models.DecimalField(max_digits=10, decimal_places=2)
    price_at_purchase = models.DecimalField(max_digits=10, decimal_places=2)