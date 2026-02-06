<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Results - Flight Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: rgba(166, 186, 155);
        }
        .results-container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(199, 227, 184);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(77, 163, 82, 0.1);
        }
        .flight-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 20px;
            padding: 20px;
            transition: transform 0.2s;
            background: white;
        }
        .flight-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .flight-route {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .airport-code {
            font-weight: bold;
            font-size: 1.2em;
        }
        .airline-info {
            text-align: center;
        }
        .price {
            text-align: right;
            font-size: 1.5em;
            font-weight: bold;
            color: #69825b;
        }
        .search-summary {
            background-color: rgba(220, 230, 200);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .book-btn {
            margin-left: 10px;
        }
        .view-bookings-link {
            text-align: center;
            margin-top: 20px;
        }
        .btn-primary {
            background-color: #69825b !important;
            border-color: #69825b !important;
        }
        .btn-success {
            background-color: #69825b !important;
            border-color: #69825b !important;
        }
        .btn-secondary {
            background-color: #8a9a7b !important;
            border-color: #8a9a7b !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="results-container">
            <h2><i class="fas fa-plane-departure"></i> Flight Results</h2>

            <div class="search-summary">
                <h5>Your Search:</h5>
                <p>
                    <strong>{{ $departure ?? 'Unknown' }}</strong> →
                    <strong>{{ $destination ?? 'Unknown' }}</strong> |
                    Departure: <strong>{{ $departure_date ?? 'Unknown' }}</strong> |
                    Return: <strong>{{ $return_date ?? 'Unknown' }}</strong> |
                    Passengers: <strong>{{ $passengers ?? '1' }}</strong>
                </p>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Showing available flights based on your search criteria.
            </div>

            <!-- ---------------- Flight results ---------------- -->
            <div class="flight-card">
                <div class="flight-route">
                    <div>
                        <span class="airport-code">JFK</span> → <span class="airport-code">LAX</span>
                        <div class="mt-1">Mon, Feb 15 • 8:30 AM - 11:45 AM</div>
                    </div>
                    <div class="airline-info">
                        <i class="fas fa-plane"></i> Airline A
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="price">$450</div>
                        <a href="{{ route('flight.book', ['from' => 'JFK', 'to' => 'LAX', 'date' => '2026-02-15', 'return_date' => '2026-02-20', 'price' => 450, 'airline' => 'Airline A']) }}" class="btn btn-success book-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="flight-card">
                <div class="flight-route">
                    <div>
                        <span class="airport-code">JFK</span> → <span class="airport-code">LAX</span>
                        <div class="mt-1">Mon, Feb 15 • 1:15 PM - 4:30 PM</div>
                    </div>
                    <div class="airline-info">
                        <i class="fas fa-plane"></i> Airline B
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="price">$380</div>
                        <a href="{{ route('flight.book', ['from' => 'JFK', 'to' => 'LAX', 'date' => '2026-02-15', 'return_date' => '2026-02-20', 'price' => 380, 'airline' => 'Airline B']) }}" class="btn btn-success book-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="flight-card">
                <div class="flight-route">
                    <div>
                        <span class="airport-code">JFK</span> → <span class="airport-code">LAX</span>
                        <div class="mt-1">Mon, Feb 15 • 6:45 PM - 10:00 PM</div>
                    </div>
                    <div class="airline-info">
                        <i class="fas fa-plane"></i> Airline C
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="price">$520</div>
                        <a href="{{ route('flight.book', ['from' => 'JFK', 'to' => 'LAX', 'date' => '2026-02-15', 'return_date' => '2026-02-20', 'price' => 520, 'airline' => 'Airline C']) }}" class="btn btn-success book-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="flight-card">
                <div class="flight-route">
                    <div>
                        <span class="airport-code">LAX</span> → <span class="airport-code">JFK</span>
                        <div class="mt-1">Sat, Feb 20 • 9:00 AM - 5:15 PM</div>
                    </div>
                    <div class="airline-info">
                        <i class="fas fa-plane"></i> Airline A
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="price">$420</div>
                        <a href="{{ route('flight.book', ['from' => 'LAX', 'to' => 'JFK', 'date' => '2026-02-20', 'return_date' => '2026-02-20', 'price' => 420, 'airline' => 'Airline A']) }}" class="btn btn-success book-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="flight-card">
                <div class="flight-route">
                    <div>
                        <span class="airport-code">LAX</span> → <span class="airport-code">JFK</span>
                        <div class="mt-1">Sat, Feb 20 • 2:30 PM - 10:45 PM</div>
                    </div>
                    <div class="airline-info">
                        <i class="fas fa-plane"></i> Airline D
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="price">$390</div>
                        <a href="{{ route('flight.book', ['from' => 'LAX', 'to' => 'JFK', 'date' => '2026-02-20', 'return_date' => '2026-02-20', 'price' => 390, 'airline' => 'Airline D']) }}" class="btn btn-success book-btn">Book Now</a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('flight.search') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Back to Search
                </a>
                <a href="{{ route('my.bookings') }}" class="btn btn-primary">
                    <i class="fas fa-ticket-alt"></i> My Bookings
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>