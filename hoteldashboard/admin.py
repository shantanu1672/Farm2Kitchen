from django.contrib import admin
from .models import Hotel, Farmer, Produce, CartItem, Order, OrderItem

admin.site.register(Hotel)
admin.site.register(Farmer)
admin.site.register(Produce)
admin.site.register(CartItem)
admin.site.register(Order)
admin.site.register(OrderItem)