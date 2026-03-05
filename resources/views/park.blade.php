{{-- 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <button class="fetch-btn">
        Fetch Users
    </button>

    <div class="users-container"></div>

    <script>
      let button = document.querySelector('.fetch-btn');

      button.addEventListener('click', async () => {
        const response = await fetch('http://127.0.0.1:8000/api/users');
        const data = await response.json();
        renderUsers(data);
      });

      function renderUsers(userData) {
        const ul = document.createElement('ul');
        
        userData.forEach((user) => {
          const li = document.createElement('li');
          li.textContent = user.name;
          ul.appendChild(li);
        });

        const div = document.querySelector('.users-container');
        div.appendChild(ul);
      }
    </script>
</body>
</html> --}}

<html>
    <head>
        <title>App Name - @yield('title')</title>
    </head>
    <body>
        @section('sidebar')
            This is the master sidebar.
        @show
 
        <div class="container">
            @yield('content')
        </div>
    </body>
</html>