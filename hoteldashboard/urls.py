# hoteldashboard/urls.py
from django.urls import path
from . import views
from .views import hotel_dashboard, browse_farmer, my_cart, hotel_profile 


urlpatterns = [
    path('', views.hotel_dashboard, name='hotel_dashboard'),
    path('browse/', views.browse_farmer, name='browse_farmer'),
    path('cart/', views.my_cart, name='my_cart'),
    path('profile/', views.hotel_profile, name='hotel_profile'),

]