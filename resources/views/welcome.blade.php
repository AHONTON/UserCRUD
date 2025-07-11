<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bienvenue - Gestion Utilisateurs</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/scrollreveal"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    html, body {
      scroll-behavior: smooth;
    }

    /* Loader */
    #loader {
      position: fixed;
      z-index: 50;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: #0c1e45;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .spinner {
      border: 6px solid #e2e8f0;
      border-top: 6px solid #3b82f6;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Animated background */
    .bg-animated {
      background: linear-gradient(-45deg, #1e3a8a, #0f172a, #1e40af, #2563eb);
      background-size: 400% 400%;
      animation: gradientBG 12s ease infinite;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
  </style>
</head>

<body class="bg-animated text-white font-sans min-h-screen flex items-center justify-center px-4 relative">

  <!-- Loader -->
  <div id="loader">
    <div class="spinner"></div>
  </div>

  <!-- Main Content -->
  <section id="main-content" class="max-w-6xl mx-auto flex flex-col md:flex-row items-center p-8 md:p-16 gap-12 opacity-0">

    <div id="text-content" class="md:flex-1 text-center md:text-left space-y-6">
      <h1 class="text-4xl md:text-5xl font-extrabold drop-shadow-lg">
        Bienvenue dans <span class="text-blue-200">votre gestionnaire d’utilisateurs</span>
      </h1>
      <p class="text-blue-200 text-lg md:text-xl leading-relaxed">
        Gérez facilement vos utilisateurs grâce à une interface simple, intuitive et 
        <span class="font-semibold text-white">puissante</span>.
        Consultez, ajoutez, modifiez et supprimez rapidement vos utilisateurs.
      </p>
      <a href="{{ route('users.index') }}"
         class="inline-block bg-gray-900 hover:bg-blue-600 text-white font-bold py-3 px-8 rounded-full shadow-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-blue-300">
        Accéder à la liste des utilisateurs
      </a>

      <!-- Icônes sociales -->
      <div class="flex justify-center md:justify-start gap-4 mt-6 text-xl">
        <a href="#" class="hover:text-blue-400 transition"><i class="fab fa-facebook"></i></a>
        <a href="#" class="hover:text-blue-400 transition"><i class="fab fa-twitter"></i></a>
        <a href="#" class="hover:text-blue-400 transition"><i class="fab fa-linkedin"></i></a>
        <a href="#" class="hover:text-blue-400 transition"><i class="fab fa-github"></i></a>
      </div>
    </div>

    <div id="image-container" class="md:flex-1 max-w-md">
      <img 
        src="https://proxymedia.woopic.com/api/v1/images/813%2Fpro%2Factu-drupal%2F4d1%2F50c%2F3b5f07e0af1bf3c82fa06a235a%2Fmail-bienvenue.jpg?format=1280x550&croptofit=true&quality=80" 
        alt="Illustration gestion utilisateurs" 
        class="rounded-3xl shadow-lg object-cover w-full h-auto transform hover:scale-105 transition duration-500" 
        loading="lazy"
      />
    </div>

  </section>

  <!-- Scripts -->
  <script>
    window.addEventListener("load", () => {
      const loader = document.getElementById("loader");
      const main = document.getElementById("main-content");
      loader.style.display = "none";
      main.classList.remove("opacity-0");

      ScrollReveal().reveal('#text-content', {
        duration: 1000,
        origin: 'left',
        distance: '50px',
        easing: 'ease-out',
        reset: false
      });

      ScrollReveal().reveal('#image-container', {
        duration: 1000,
        origin: 'right',
        distance: '50px',
        easing: 'ease-out',
        reset: false
      });
    });
  </script>

</body>
</html>
