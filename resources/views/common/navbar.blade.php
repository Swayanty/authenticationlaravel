<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">Employee Management</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <!-- If the user is authenticated -->
      @auth
        <li class="nav-item">
          <span class="navbar-text text-white mr-3">Hello, {{ auth()->user()->name }}</span> <!-- Display the username -->
        </li>
      @endauth



      <!-- If the user is not authenticated, show login link -->
      @guest
        <li class="nav-item">
          <a href="{{ route('login') }}" class="btn btn-primary mr-2">Login</a>
        </li>
      @endguest

      <!-- Logout Button (only for authenticated users) -->
      @auth
        <li class="nav-item">
          <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
        </li>
      @endauth
    </ul>
  </div>
</nav>
