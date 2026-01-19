# hoteldashboard/views.py
from django.shortcuts import render
from django.http import HttpResponse



def hotel_dashboard(request):
    return render(request, 'hoteldashboard/hotel_dashboard.html')

def browse_farmer(request):
    return render(request, 'hoteldashboard/browse_farmer.html')

def my_cart(request):
    return render(request, 'hoteldashboard/my_cart.html')

def hotel_profile(request):
    return render(request, 'hoteldashboard/hotel_profile.html')