<x-app-layout>
<div class="container mt-5">
<html lang="en">
<head>  
    <style>
        body {
  margin: 0;
  font-family: sans-serif;
}

.topnav {
  overflow: hidden;
  background-color: #f0eeee;
  width: 100px;
}

.topnav a {
  float: left;
  display: block;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

.sidebar {
  height: 100%;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #333;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidebar a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 18px;
  color: #f2f2f2;
  display: block;
  transition: 0.3s;
}

.sidebar a:hover {
  color: #ddd;
}

.sidebar .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
  text-decoration: none;
}

.openbtn {
  font-size: 20px;
  cursor: pointer;
  background-color: linear-gradient(0,0,0,0.1);
  color: white;
  padding: 10px 15px;
  border: none;
  position: fixed;
  top: 10px;
  left: 10px;
  z-index: 2;
}

.openbtn:hover {
  background-color: #4869fa;
}

#main {
  transition: margin-left .5s;
  padding: 16px;
}

@media screen and (max-width: 600px) {
  .sidebar {padding-top: 15px;}
  .sidebar a {font-size: 16px;}
}

.icons {
  display: flex;
  align-items: center;
  justify-content: center;
}

.profile-container {
  text-align: center;
  margin-top: 20px;
  padding-left: 260px;
}

.profile-photo {
  width: 150px;
  height: 150px;
  border-radius: 100%;
  object-fit: cover;
  border: 4px solid #333;
  align-items: center;
  justify-content: center;
}

.profile-photo:hover {
  transform: scale(1.05);
}

.intro {
  font-family: 'Times New Roman', Times, serif;
  font-size: 50px;
  font-weight: 200;
  padding-top: 200px;
  text-align: center;
  padding-bottom: 160px;
}

#projects {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  flex-wrap: wrap;
  margin-top: 2rem;
}

.card {
  background: linear-gradient(135deg, #000000f8, #050505bb);
  width: 1400px;
  height: 700px;
  border: 1px solid #ddd;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  margin: 20px auto;
  font-size: 45px;
  font-weight: 200;
  color: #fff;
  padding: 1rem;
  transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

html {
  height: 100%;
}

.bg {
  animation: slide 3s ease-in-out infinite alternate;
  background-image: linear-gradient(-60deg, rgb(9, 17, 6) 50%, #09f 50%);
  bottom: 0;
  left: -50%;
  opacity: .5;
  position: fixed;
  right: -50%;
  top: 0;
  z-index: -1;
}

.bg2 {
  animation-direction: alternate-reverse;
  animation-duration: 4s;
}

.bg3 {
  animation-duration: 5s;
}

.content {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  margin: 0;
  padding: 0;
  color: #fff;
}

h1 {
  font-family: monospace;
}

@keyframes slide {
  0% { transform: translateX(-25%); }
  100% { transform: translateX(25%); }
}

header {
  background-color: rgba(0, 0, 0, 0.7);
  color: #fff;
  padding: 2rem 0;
  text-align: center;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
}

header h1 {
  margin-bottom: 0.5rem;
  font-size: 2.5rem;
  font-weight: bold;
  letter-spacing: -0.02em;
}

header p {
  font-size: 1.1rem;
  color: #eee;
}

section {
  padding: 3rem 2rem;
  margin: 2rem auto;
  max-width: 960px;
  max-height: 400px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  background-color: rgba(8, 8, 8, 0.849);
  backdrop-filter: blur(10px);
  color: #fff;
}

h1, h2 {
  color: #fff;
  margin-bottom: 1rem;
  border-bottom: 2px solid rgba(255, 255, 255, 0.3);
  padding-bottom: 5px;
  text-align: center;
}

.skills, .projects {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
}

.skill, .project {
  background-color: rgba(255, 255, 255, 0.205);
  padding: 1.2rem;
  text-align: center;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease-in-out;
}

.skill:hover, .project:hover {
  transform: translateY(-5px);
}

.skill h3, .project h3 {
  color: #fff;
  margin-bottom: 0.5rem;
  font-size: 1.1rem;
}

.contact-info {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
  background-color: rgba(255, 255, 255, 0.2);
  padding: 1.5rem;
  border-radius: 8px;
  text-align: center;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  max-width: 400px;
  margin: 2rem auto;
}

.contact-info p, .contact-info a {
  color: #fff;
  font-size: 1.1rem;
  text-decoration: none;
}

.contact-info a:hover {
  text-decoration: underline;
}

footer {
  background-color: rgba(0, 0, 0, 0.8);
  color: #fff;
  text-align: center;
  padding: 1.5rem 0;
  position: static;
  width: 100%;
  bottom: 0;
  box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.2);
}

.about {
  padding: 4rem;
  text-align: center;
  font-size: 1.2rem;
  line-height: 1.7;
  border-radius: 12px;
  margin: 2rem auto;
  max-width: 800px;
  background: linear-gradient(135deg, #000000f8, #050505bb);
  backdrop-filter: blur(10px);
  color: #fff;
}

.about a {
  color: #add8e6;
  text-decoration: none;
  font-weight: bold;
}

.about a:hover {
  text-decoration: underline;
  color: #87ceeb;
}

.container-photo {
  width: 100%;
  height: 100%;
  overflow: hidden;
  position: relative;
  display: flex;
  justify-content: flex-end;
  align-items: flex-end;
}

.img {
  width: 400px;
  height: auto;
  padding-top: 150px;
}

.animated-text {
  font-family: 'Times New Roman', Times, serif;
  padding-bottom: 10px;
  padding-left: 20px;
  font-size: 45px;
  font-weight: 200;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  opacity: 0;
  transform: translateY(20px);
  animation: fadeSlideIn 9s forwards;
}

@keyframes fadeSlideIn {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.card-content {
  display: flex;
  align-items: center;
}

.text-container {
  flex-grow: 1;
  margin-right: 20px;
}

#skills {
  background: linear-gradient(135deg, #000000, #434343);
  color: #fff;
  padding: 3rem 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  max-width: 1200px;
  margin: 2rem auto;
}

#skills .container {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
}

.about-col-1 img {
  width: 100%;
  max-width: 400px;
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.about-col-2 {
  flex: 1;
  text-align: left;
  font-size: 1.1rem;
  line-height: 1.8;
}

.tab-titles {
  display: flex;
  gap: 1rem;
  margin-top: 1rem;
  align-items: center;
}

.tab-links {
  cursor: pointer;
  padding: 0.5rem 1rem;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 8px;
  transition: background 0.3s ease;
}

.tab-links:hover,
.tab-links.active-link {
  background: rgba(255, 255, 255, 0.3);
}

.tab-contents {
  display: none;
  margin-top: 1rem;
}

.tab-contents.active-tab {
  display: block;
}

.tab-contents ul {
  list-style: none;
  padding: 0;
}

.tab-contents li {
  margin-bottom: 1rem;
}

.tab-contents span {
  font-weight: bold;
  color: #add8e6;
}

#services {
  background: linear-gradient(135deg, #000000, #434343);
  color: #fff;
  padding: 3rem 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  max-width: 1200px;
  margin: 2rem auto;
  text-align: center;
}

#services .sub-title {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 2rem;
  color: #f1f2f3;
  font-family: 'Times New Roman', Times, serif;
}

.services-list {
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
  justify-content: center;
}

.services-list div {
  background: rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 2rem;
  width: 300px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.services-list div:hover {
  transform: translateY(-10px);
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
}

.services-list i {
  font-size: 3rem;
  margin-bottom: 1rem;
  color: #add8e6;
}

.services-list h2 {
  font-size: 1.5rem;
  margin-bottom: 1rem;
  color: #fff;
}

.services-list p {
  font-size: 1rem;
  line-height: 1.6;
  color: #ddd;
  margin-bottom: 1rem;
}

.services-list a {
  color: #add8e6;
  text-decoration: none;
  font-weight: bold;
  transition: color 0.3s ease;
}

.services-list a:hover {
  color: #87ceeb;
}

@media (max-width: 768px) {
  .services-list {
    flex-direction: column;
    align-items: center;
  }
  .services-list div {
    width: 100%;
    max-width: 400px;
  }
  .carousel-item img {
    height: 50px;
  }
}

#portfolio {
  background: linear-gradient(135deg, #1d1d1d, #1a1919b6);
  color: #fff;
  padding: 5rem 3rem;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  max-width: 1400px;
  margin: 2rem auto;
  text-align: center;
  max-height: 20000px;
}

#portfolio .sub-title {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 2rem;
  color: #ffffff;
  font-family: 'Times New Roman', Times, serif;
}

.carousel-inner {
  position: relative;
  display: flex;
  flex-direction: row;
}

.carousel-item {
  max-width: 10000px;
  max-height: 2900px;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: transform 0.5s ease;
}

.carousel-item img {
  width: 100%;
  height: 400px;
  object-fit: cover;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.carousel-caption {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(0, 0, 0, 0.6);
  padding: 1rem 2rem;
  border-radius: 8px;
  color: #fff;
  text-align: center;
}

.carousel-caption h3 {
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
  color: #add8e6;
}

.carousel-caption p {
  font-size: 1rem;
  color: #ddd;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
  background-color: #add8e6;
  border-radius: 50%;
  padding: 10px;
}

.carousel-control-prev-icon:hover,
.carousel-control-next-icon:hover {
  background-color: #87ceeb;
}

@media (max-width: 768px) {
  .carousel-item img {
    height: 250px;
  }
  .carousel-caption {
    font-size: 0.9rem;
  }
}

#resume {
  background: linear-gradient(135deg, #1d1d1d, #434343);
  color: #fff;
  padding: 3rem 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  max-width: 1200px;
  margin: 2rem auto;
  text-align: center;
}

#resume .sub-title {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 1.5rem;
  color: #ffffff;
  font-family: 'Times New Roman', Times, serif;
}

#resume p {
  font-size: 1.2rem;
  margin-bottom: 2rem;
  color: #ddd;
}

#resume .btn {
  display: inline-block;
  padding: 0.8rem 2rem;
  background: #add8e6;
  color: #000;
  font-weight: bold;
  border-radius: 8px;
  text-decoration: none;
  transition: background 0.3s ease, transform 0.3s ease;
}

#resume .btn:hover {
  background: #87ceeb;
  transform: scale(1.05);
}

.hard-skills-list .list-group-item {
  position: relative;
  transition: transform 0.2s, box-shadow 0.2s, background 0.2s, color 0.2s;
  cursor: pointer;
  background: #fff; /* Changed from rgba(255,255,255,0.07) to white */
  border: none;
}

.hard-skills-list .list-group-item:hover {
  transform: translateY(-6px) scale(1.07);
  background: #f0f4fa; /* Light shade for hover */
  color: #232b3b;
  box-shadow: 0 6px 18px rgba(0,0,0,0.18);
}

.hard-skills-list .list-group-item i {
  transition: color 0.2s;
}

.hard-skills-list .list-group-item:hover i {
  color: #00e6e6 !important;
}

/* Tooltip styles */
.hard-skills-list .list-group-item::after {
  content: attr(data-tooltip);
  position: absolute;
  left: 50%;
  bottom: 110%;
  transform: translateX(-50%);
  background: #222;
  color: #fff;
  padding: 6px 14px;
  border-radius: 6px;
  white-space: nowrap;
  opacity: 0;
  pointer-events: none;
  font-size: 0.95rem;
  transition: opacity 0.2s, transform 0.2s;
  z-index: 10;
}

.hard-skills-list .list-group-item:hover::after {
  opacity: 1;
  transform: translateX(-50%) translateY(-6px);
}
    </style>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>My Portfolio</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>
</head>



        <div class="bg"></div>
        <div class="bg2"></div>
        <div class="bg3"></div>
        <div class="content">
        <header>
            <div id="main">
        <button class="openbtn" onclick="openNav()"><i class="fa-solid fa-bars"></i> Menu</button>
            <h1 style="font-family: 'Times New Roman', Times, serif;">
                <i class="fa-solid fa-user"></i> Carl Villafranca
            </h1>
            <p><i class="fa-solid fa-code"></i> Web Developer | <i class="fa-solid fa-paint-brush"></i> Designer | <i class="fa-solid fa-lightbulb"></i> Problem Solver</p>
        </header>
        <div id="mySidebar" class="sidebar">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()"><i class="fa-solid fa-xmark"></i></a>
  <a href="#main"><i class="fa-solid fa-house"></i> Home</a>
  <a href="#contact"><i class="fa-solid fa-envelope"></i> Contact</a>
  <a href="#skills"><i class="fa-solid fa-gears"></i> Skills</a>
  <a href="#services"><i class="fa-solid fa-briefcase"></i> Services</a>
  <a href="#portfolio"><i class="fa-solid fa-images"></i> Portfolio</a>
</div>
   

<div id="main">
  <button class="openbtn" onclick="openNav()">☰ Menu</button>
  
</div>

<script>
function openNav() {
  document.getElementById("mySidebar").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
}

function closeNav() {
  document.getElementById("mySidebar").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
}
</script>
    <div class="parallax">
            <div class="card">
                <h1 style="font-family: 'Times New Roman', Times, serif;">
                    <i class="fa-solid fa-hand-wave"></i> Welcome to My Portfolio
                </h1>
                <div class="card-content"> 
                    <div class="text-container">
                        <span class="animated-text">
                            Hello, I'm Carl Villafranca<br>
                            Welcome to my Portfolio<br>
                            I am a Web Developer<br>
                            and I love coding!<br>
                            I create beautiful and functional websites<br>
                            that provide great user experiences.
                        </span>
                    </div>
                    <img src="https://github.com/pielbourne78/CarlPortfolio/blob/main/carl.jpg?raw=true" alt="Img" class="img">
                </div>
             </div>

        
            <div class="about">
            <div class="profile-container">
                <div class="img-border"><img src="https://github.com/pielbourne78/CarlPortfolio/blob/main/pfp.jpg?raw=true" alt="Profile Photo" class="profile-photo"></div>
            </div>
            <h2><i class="fa-solid fa-address-card"></i> About Me</h2>
            <p><i class="fa-solid fa-user-pen"></i> Hello, I'm a passionate web developer with experience in creating dynamic and responsive websites. I specialize in front-end development and love bringing ideas to life with code.</p>
        </div>
        </div>
            <!---skills-->
                    
        <div id="skills">
            <div class="container">
                <div class="row">
                    <div class="about-col-2">
                        <div class="tab-titles">
                            <p class="tab-links active-link" onclick="openTab('skills')"><i class="fa-solid fa-gears"></i> Skills</p>
                            <p class="tab-links" onclick="openTab('experience')"><i class="fa-solid fa-briefcase"></i> Experience</p>
                            <p class="tab-links" onclick="openTab('education')"><i class="fa-solid fa-graduation-cap"></i> Education</p>
                        </div>
                        <div class="tab-contents active-tab" id="skills-tab">
                            <ul>
                                <li>
                                    <span><i class="fa-solid fa-comments"></i> Soft Skills</span><br>
                                    <i class="fa-solid fa-comment-dots"></i> Communication,
                                    <i class="fa-solid fa-lightbulb"></i> Creativity,
                                    <i class="fa-solid fa-clock"></i> Time Management,
                                    <i class="fa-solid fa-microchip"></i> Technology,
                                    <i class="fa-solid fa-palette"></i> Color Theory,
                                    <i class="fa-solid fa-puzzle-piece"></i> Problem Solving,
                                    <i class="fa-solid fa-list-check"></i> Planning and Organization,
                                    <i class="fa-solid fa-people-group"></i> Collaboration Skills,
                                    <i class="fa-solid fa-magnifying-glass"></i> Research,
                                    <i class="fa-solid fa-face-grin-stars"></i> Taking Criticism
                                </li>
                                <li>
                                    <span><i class="fa-solid fa-laptop-code"></i> Hard Skills</span><br>
                                    <ul class="list-group list-group-horizontal flex-wrap justify-content-center hard-skills-list">
                                        <li class="list-group-item flex-fill text-center" data-tooltip="Markup language for structuring web content.">
                                            <i class="fa-brands fa-html5 me-1 text-danger"></i>HTML5
                                        </li>
                                        <li class="list-group-item flex-fill text-center" data-tooltip="Stylesheet language for designing web pages.">
                                            <i class="fa-brands fa-css3-alt me-1 text-primary"></i>CSS3
                                        </li>
                                        <li class="list-group-item flex-fill text-center" data-tooltip="Programming language for web interactivity.">
                                            <i class="fa-brands fa-js me-1 text-warning"></i>JavaScript
                                        </li>
                                        <li class="list-group-item flex-fill text-center" data-tooltip="JavaScript library for building UIs.">
                                            <i class="fa-brands fa-react me-1 text-info"></i>React
                                        </li>
                                        <li class="list-group-item flex-fill text-center" data-tooltip="JavaScript runtime for server-side apps.">
                                            <i class="fa-brands fa-node-js me-1 text-success"></i>Node.js
                                        </li>
                                        <li class="list-group-item flex-fill text-center" data-tooltip="Version control system for code.">
                                            <i class="fa-brands fa-git-alt me-1 text-danger"></i>Git
                                        </li>
                                    </ul>
                                </li>
                                <li><span><i class="fa-solid fa-phone"></i> App Development</span><br>Building Android/iOS apps</li>
                            </ul>
                        </div>
                        <div class="tab-contents" id="experience-tab">
                            <ul>
                                <li><span><i class="fa-solid fa-calendar-days"></i> 2024 - Current</span><br>Layout Ads Creator</li>
                                <li><span><i class="fa-solid fa-hand-back-fist"></i> 2024 -2025 </span><br>Professional Boxer 
                                <li><span><i class="fa-solid fa-wrench"></i> 2024 - </span><br>NC1 graduate at Tesda Navotas(welder)</li>
                                <li><span><i class="fa-solid fa-screwdriver-wrench"></i> 2023 -2024 </span><br>Mechanic Helper</li>

                            </ul>
                        </div>
                        <div class="tab-contents" id="education-tab">
                            <ul>
                                <li><span><i class="fa-solid fa-school"></i> 2021-2023</span><br>STEM Student at La Consolacion Caloocan</li>
                                <li><span><i class="fa-solid fa-graduation-cap"></i> 2013-2020</span><br> Graduated at Kasarinlan Highschool</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openTab(tabName) {
                const tabContents = document.querySelectorAll('.tab-contents');
                const tabLinks = document.querySelectorAll('.tab-links');

                tabContents.forEach(content => {
                    content.classList.remove('active-tab');
                });

                tabLinks.forEach(link => {
                    link.classList.remove('active-link');
                });

                document.getElementById(`${tabName}-tab`).classList.add('active-tab');
                document.querySelector(`.tab-links[onclick="openTab('${tabName}')"]`).classList.add('active-link');
            }
        </script>
                <!--services-->
    </section>
    <div id="services">
        <div class="container">
            <h1 class="sub-title"><i class="fa-solid fa-briefcase"></i> My Services</h1>
            <div class="services-list">
                <div>
                    <i class="fa-solid fa-pen-to-square" aria-hidden="true" style="font-size: 2rem; color: #ffffff;"></i>
                    <h2>Editing</h2>
                    <p>When you write a book, you spend day after day scanning and identifying the trees. 
                        When you’re done, you have to step back and look at the forest.</p>
                    <p>Editing is not just about correcting mistakes, but about refining your message and ensuring clarity for your audience.</p>
                    <a href="#"><i class="fa-solid fa-arrow-right"></i> Learn more</a>
                </div>
                <div>
                    <i class="fa-brands fa-app-store-ios" aria-hidden="true" style="font-size: 2rem; color: #ffffff;"></i>
                    <h2> App Designer</h2>
                    <p>As a designer, it’s important to think beyond apps and websites. Even if you’re working primarily in the digital space, 
                    remember that you’re literally surrounded by design. From architecture to fashion, right down to the simplest everyday objects like a hairbrush or toothbrush, 
                    virtually everything has been designed for human use. Design really is everywhere, so take inspiration from your surroundings</p>
                    <p>Great app design balances aesthetics and usability, creating experiences that are both beautiful and intuitive for users.</p>
                    <a href="#"><i class="fa-solid fa-arrow-right"></i> Learn more</a>
                </div>
                <div>
                    <i class="fa-solid fa-globe" aria-hidden="true" style="font-size: 2rem; color: #ffffff;"></i>
                    <h2> Web Developer</h2>
                    <p>Good code is its own best documentation. As you're about to add a comment,
                     ask yourself, "How can I improve the code so that this comment isn't needed?" Improve the code and then document it to make it even clearer.</p>
                    <p>As a web developer, I strive to build responsive, accessible, and high-performing websites that deliver value to users and clients alike.</p>
                    <a href="#"><i class="fa-solid fa-arrow-right"></i> Learn more</a>
                </div>
            </div>
        </div>
    </div>
    <div id="portfolio">
    <div class="container">
        <h1 class="sub-title"><i class="fa-solid fa-images"></i> My Portfolio</h1>
        <div id="portfolioCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://github.com/pielbourne78/CarlPortfolio/blob/main/cc.gif?raw=true" class="d-block w-100" alt="Layout Design">
                    <div class="carousel-caption">
                        <h3><i class="fa-solid fa-layer-group"></i> Layout Design</h3>
                        <p>We Develop the Visual Identity of Your Business.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://github.com/pielbourne78/CarlPortfolio/blob/main/vv.gif?raw=true" class="d-block w-100" alt="Web Design">
                    <div class="carousel-caption">
                        <h3><i class="fa-solid fa-desktop"></i> Web Design</h3>
                        <p>A strategic approach to website design and development.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src=https://github.com/pielbourne78/CarlPortfolio/blob/main/ww.gif?raw=true" class="d-block w-100" alt="System Developer">
                    <div class="carousel-caption">
                        <h3><i class="fa-solid fa-cogs"></i> System Developer</h3>
                        <p>Discover the Impressive World of Dynamic App Development.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#portfolioCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#portfolioCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
   
    </section>


    <section id="contact">
        <h2><i class="fa-solid fa-envelope"></i> Contact</h2>
        <div class="contact-info">
            <p><i class="fa-solid fa-envelope"></i> Email: <a href="mailto:carlvillafranca5@gmail.com">carlvillafranca5@gmail.com</a></p>
            <p><i class="fa-solid fa-phone"></i> Phone: +09942758072</p>
            <p><i class="fa-brands fa-facebook"></i> Facebook: <a href="https://www.facebook.com/carl.angielo" target="_blank">facebook.com/yourprofile</a></p>
            <p><i class="fa-brands fa-github"></i> GitHub: <a href="https://github.com/CarlVillafranca" target="_blank">github.com/piel.bourne75</a></p>
        </div>
    </section>

    <footer>
    <p>&copy; 2025 <i class="fa-solid fa-user"></i> Your Name. All rights reserved.</p>
    </footer>
</div>
</div>

</body>
</html>
</div>
</x-app-layout>
