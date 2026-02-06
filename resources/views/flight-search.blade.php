<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: rgba(166, 186, 155);
        }
        .flight-search-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: rgba(199, 227, 184);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(77, 163, 82, 0.1);
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .destination-row {
            display: flex;
            gap: 15px;
            align-items: end;
        }
        .date-row {
            display: flex;
            gap: 15px;
        }
        .date-col {
            flex: 1;
        }
        .swap-btn {
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        .search-btn {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            font-size: 18px;
            background-color: #69825b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="flight-search-container">
            <div class="form-header">
                <h2><i class="fas fa-plane"></i> Flight Search</h2>
                <p class="text-muted">Find your perfect flight deal</p>
            </div>

            <form action="{{ route('flights.results') }}" method="GET">
                <!-- ---------------- Destination Selection ---------------- -->
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="departure" class="form-label">From</label>
                            <select name="departure" id="departure" class="form-select" required>
                                <option value="">Select Departure City</option>
                                <option value="NYC">New York (JFK)</option>
                                <option value="LAX">Los Angeles (LAX)</option>
                                <option value="LHR">London (Heathrow)</option>
                                <option value="CDG">Paris (Charles de Gaulle)</option>
                                <option value="DXB">Dubai (Dubai Intl)</option>
                                <option value="SYD">Sydney (Kingsford Smith)</option>
                                <option value="NRT">Tokyo (Narita)</option>
                                <option value="SIN">Singapore (Changi)</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-end justify-content-center">
                        <button type="button" class="btn btn-outline-secondary swap-btn" onclick="swapAirports()">
                            <i class="fas fa-exchange-alt"></i>
                        </button>
                    </div>

                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="destination" class="form-label">To</label>
                            <select name="destination" id="destination" class="form-select" required>
                                <option value="">Select Destination City</option>
                                <option value="NYC">New York (JFK)</option>
                                <option value="LAX">Los Angeles (LAX)</option>
                                <option value="LHR">London (Heathrow)</option>
                                <option value="CDG">Paris (Charles de Gaulle)</option>
                                <option value="DXB">Dubai (Dubai Intl)</option>
                                <option value="SYD">Sydney (Kingsford Smith)</option>
                                <option value="NRT">Tokyo (Narita)</option>
                                <option value="SIN">Singapore (Changi)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- ---------------- Date Selection ---------------- -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="departure_date" class="form-label">Departure Date</label>
                            <input type="date" name="departure_date" id="departure_date" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="return_date" class="form-label">Return Date</label>
                            <input type="date" name="return_date" id="return_date" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>

                <!-- ---------------- Passenger Count ---------------- -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="passengers" class="form-label">Passenger(s)</label>
                            <select name="passengers" id="passengers" class="form-select">
                                <option value="1" selected>1 Passenger</option>
                                <option value="2">2 Passengers</option>
                                <option value="3">3 Passengers</option>
                                <option value="4">4 Passengers</option>
                                <option value="5">5 Passengers</option>
                                <option value="6">6 Passengers</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- ---------------- Search Button ---------------- -->
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary search-btn">
                            <i class="fas fa-search"></i> Search Flights
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('departure_date').addEventListener('change', function() {
            const departureDate = this.value;
            const returnInput = document.getElementById('return_date');
            returnInput.setAttribute('min', departureDate);
            if (returnInput.value && returnInput.value < departureDate) {
                returnInput.value = departureDate;
            }
        });

        function swapAirports() {
            const departureSelect = document.getElementById('departure');
            const destinationSelect = document.getElementById('destination');

            const departureValue = departureSelect.value;
            const destinationValue = destinationSelect.value;

            departureSelect.value = destinationValue;
            destinationSelect.value = departureValue;
        }
    </script>
</body>
</html>