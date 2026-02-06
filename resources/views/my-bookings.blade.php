<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Flight Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: rgba(166, 186, 155);
        }
        .bookings-container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(199, 227, 184);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(77, 163, 82, 0.1);
        }
        .booking-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 20px;
            background: white;
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .booking-details {
            display: flex;
            justify-content: space-between;
        }
        .airport-code {
            font-weight: bold;
            font-size: 1.2em;
        }
        .booking-status {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: bold;
        }
        .status-confirmed {
            background-color: rgba(220, 230, 200);
            color: #69825b;
        }
        .empty-bookings {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        .empty-bookings i {
            font-size: 3em;
            margin-bottom: 15px;
        }
        .price {
            font-size: 1.5em;
            font-weight: bold;
            color: #69825b;
        }
        .btn-primary {
            background-color: #69825b !important;
            border-color: #69825b !important;
        }
        .btn-secondary {
            background-color: #8a9a7b !important;
            border-color: #8a9a7b !important;
        }
        .btn-outline-danger {
            color: #dc3545;
            border-color: #dc3545;
        }
        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="bookings-container">
            <h2><i class="fas fa-ticket-alt"></i> My Bookings</h2>

            @if(session('bookings') && count(session('bookings')) > 0)
                <div class="alert alert-info" style="background-color: rgba(220, 230, 200); border-color: #d4edda;">
                    <i class="fas fa-info-circle"></i> You have {{ count(session('bookings')) }} flight booking(s).
                </div>

                @foreach(session('bookings') as $index => $booking)
                    <div class="booking-card">
                        <div class="booking-header">
                            <h4>Booking #{{ $index + 1 }}</h4>
                            <span class="booking-status status-confirmed">CONFIRMED</span>
                        </div>

                        <div class="booking-details">
                            <div>
                                <span class="airport-code">{{ $booking['from'] }}</span> →
                                <span class="airport-code">{{ $booking['to'] }}</span>
                                <div class="mt-2">
                                    <i class="fas fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($booking['date'])->format('D, M j, Y') }}
                                    @if($booking['return_date'] !== $booking['date'])
                                        - {{ \Carbon\Carbon::parse($booking['return_date'])->format('D, M j, Y') }}
                                    @endif
                                </div>
                                <div>
                                    <i class="fas fa-plane"></i> {{ $booking['airline'] }}
                                </div>
                            </div>

                            <div class="text-end">
                                <div class="price">
                                    ${{ number_format($booking['price'], 2) }}
                                </div>
                                <div class="mt-2">
                                    <span class="badge" style="background-color: #8a9a7b; color: white;">Booking ID: {{ $booking['id'] }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 text-end">
                            <button class="btn btn-outline-danger btn-sm" onclick="cancelBooking({{ $index }})">
                                <i class="fas fa-times"></i> Cancel Booking
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty-bookings">
                    <i class="fas fa-ticket-alt text-muted"></i>
                    <h4>No bookings yet</h4>
                    <p class="text-muted">You haven't made any flight bookings yet.</p>
                    <a href="{{ route('flight.search') }}" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search Flights
                    </a>
                </div>
            @endif

            <div class="text-center mt-4">
                <a href="{{ route('flight.search') }}" class="btn btn-secondary">
                    <i class="fas fa-plus"></i> Book More Flights
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function cancelBooking(index) {
            if(confirm('Are you sure you want to cancel this booking?')) {
                window.location.href = '/remove-booking/' + index;
            }
        }
    </script>
</body>
</html>