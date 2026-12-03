<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portfolio | Nama Kamu</title>

    <meta
        name="description"
        content="Portfolio personal Nama Kamu - Web Developer & UI/UX Designer"
    >

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <!-- Icons -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <!-- CSS -->
    <style>
        /* =========================================
   RESET
========================================= */

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: "Inter", sans-serif;
    background: #08090d;
    color: #f5f7fa;
    line-height: 1.6;
    overflow-x: hidden;
}

img {
    width: 100%;
    display: block;
}

a {
    text-decoration: none;
    color: inherit;
}

button,
input,
textarea {
    font-family: inherit;
}

button {
    border: none;
    cursor: pointer;
}

::selection {
    background: #7c3aed;
    color: white;
}


/* =========================================
   VARIABLES
========================================= */

:root {
    --primary: #8b5cf6;
    --secondary: #06b6d4;
    --accent: #a855f7;

    --bg: #08090d;
    --bg-light: #101118;
    --card: rgba(255, 255, 255, 0.05);
    --card-border: rgba(255, 255, 255, 0.09);

    --text: #f5f7fa;
    --text-light: #a1a8b3;
    --text-dark: #6d7480;

    --gradient:
        linear-gradient(
            135deg,
            #8b5cf6,
            #06b6d4
        );

    --container: 1180px;
}


/* =========================================
   GLOBAL
========================================= */

.container {
    width: min(var(--container), calc(100% - 40px));
    margin: auto;
}

.section {
    position: relative;
    padding: 110px 0;
}

.section-heading {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 60px;
}

.section-subtitle {
    display: inline-block;
    color: #a78bfa;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 3px;
    margin-bottom: 12px;
}

.section-heading h2 {
    font-family: "Poppins", sans-serif;
    font-size: clamp(34px, 5vw, 52px);
    line-height: 1.15;
    margin-bottom: 16px;
}

.section-heading h2 span,
.hero h1 span,
.about-content h3 span {
    background: var(--gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.section-heading p {
    color: var(--text-light);
}


/* =========================================
   BUTTON
========================================= */

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    padding: 14px 25px;

    border-radius: 12px;

    background: var(--gradient);
    color: white;

    font-weight: 700;

    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease;
}

.btn:hover {
    transform: translateY(-3px);

    box-shadow:
        0 15px 35px rgba(139, 92, 246, 0.25);
}

.btn-small {
    padding: 11px 20px;
    font-size: 14px;
}

.btn-outline {
    background: transparent;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

.btn-outline:hover {
    background: rgba(255, 255, 255, 0.05);
}


/* =========================================
   HEADER
========================================= */

.header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;

    z-index: 1000;

    background: rgba(8, 9, 13, 0.72);

    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);

    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

.navbar {
    min-height: 80px;

    display: flex;
    align-items: center;
    justify-content: space-between;
}

.logo {
    font-family: "Poppins", sans-serif;

    font-size: 24px;
    font-weight: 800;
}

.logo span {
    color: #8b5cf6;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 32px;
}

.nav-link {
    position: relative;

    color: #aeb4c0;
    font-size: 14px;
    font-weight: 500;

    transition: color 0.3s ease;
}

.nav-link::after {
    content: "";

    position: absolute;

    bottom: -8px;
    left: 0;

    width: 0;
    height: 2px;

    background: var(--gradient);

    transition: width 0.3s ease;
}

.nav-link:hover,
.nav-link.active {
    color: white;
}

.nav-link:hover::after,
.nav-link.active::after {
    width: 100%;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.menu-toggle {
    display: none;

    width: 42px;
    height: 42px;

    border-radius: 10px;

    color: white;
    background: rgba(255, 255, 255, 0.06);

    font-size: 18px;
}


/* =========================================
   HERO
========================================= */

.hero {
    min-height: 100vh;

    display: flex;
    align-items: center;

    padding-top: 140px;
    overflow: hidden;
}

.hero-container {
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    align-items: center;

    gap: 70px;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    padding: 8px 14px;

    margin-bottom: 20px;

    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 100px;

    background: rgba(255,255,255,0.04);

    color: #c8ced8;

    font-size: 13px;
}

.status-dot {
    width: 8px;
    height: 8px;

    border-radius: 50%;

    background: #22c55e;

    box-shadow: 0 0 12px #22c55e;
}

.hero-small-title {
    margin-bottom: 5px;

    color: #a1a8b3;

    font-size: 16px;
}

.hero h1 {
    font-family: "Poppins", sans-serif;

    font-size: clamp(46px, 7vw, 82px);

    line-height: 1.05;

    margin-bottom: 10px;
}

.hero h2 {
    color: #d5dae2;

    font-family: "Poppins", sans-serif;

    font-size: clamp(23px, 3vw, 34px);

    margin-bottom: 22px;
}

.typing-text {
    color: #a78bfa;
}

.hero-description {
    max-width: 590px;

    margin-bottom: 32px;

    color: #969eab;

    font-size: 16px;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;

    gap: 14px;

    margin-bottom: 35px;
}

.hero-social {
    display: flex;
    gap: 12px;
}

.hero-social a {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 10px;

    color: #9ca3af;

    transition: 0.3s ease;
}

.hero-social a:hover {
    color: white;

    background: rgba(139, 92, 246, 0.15);

    border-color: rgba(139, 92, 246, 0.4);

    transform: translateY(-4px);
}


/* Hero image */

.hero-image {
    position: relative;

    min-height: 600px;

    display: flex;
    align-items: center;
    justify-content: center;
}

.image-glow {
    position: absolute;

    width: 370px;
    height: 370px;

    border-radius: 50%;

    background:
        radial-gradient(
            circle,
            rgba(139, 92, 246, 0.35),
            transparent 70%
        );

    filter: blur(20px);
}

.profile-card {
    position: relative;

    width: min(390px, 80%);

    padding: 12px;

    z-index: 2;

    border-radius: 35px;

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,0.16),
            rgba(255,255,255,0.04)
        );

    border: 1px solid rgba(255,255,255,0.12);

    transform: rotate(4deg);

    box-shadow:
        0 40px 100px rgba(0,0,0,0.4);
}

.profile-card img {
    height: 520px;

    object-fit: cover;

    border-radius: 28px;

    filter: saturate(0.9);
}

.profile-decoration {
    position: absolute;

    border-radius: 50%;

    border: 1px solid rgba(255,255,255,0.08);
}

.decoration-1 {
    width: 100px;
    height: 100px;

    top: -40px;
    right: -40px;
}

.decoration-2 {
    width: 70px;
    height: 70px;

    bottom: -25px;
    left: -25px;
}

.floating-card {
    position: absolute;

    z-index: 3;

    display: flex;
    align-items: center;
    gap: 12px;

    padding: 15px 18px;

    border:
        1px solid rgba(255,255,255,0.1);

    background:
        rgba(18, 20, 27, 0.75);

    backdrop-filter: blur(15px);

    border-radius: 15px;

    box-shadow:
        0 20px 50px rgba(0,0,0,0.35);
}

.floating-card i {
    width: 42px;
    height: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    background: rgba(139,92,246,0.14);

    color: #a78bfa;
}

.floating-card div {
    display: flex;
    flex-direction: column;
}

.floating-card strong {
    font-size: 18px;
}

.floating-card span {
    color: #8f96a2;
    font-size: 11px;
}

.card-project {
    top: 18%;
    left: 0;
}

.card-experience {
    bottom: 17%;
    right: 0;
}

.scroll-down {
    position: absolute;

    bottom: 30px;
    left: 50%;

    transform: translateX(-50%);

    display: flex;
    flex-direction: column;
    align-items: center;

    gap: 8px;

    color: #6f7682;

    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
}


/* Decorative circles */

.hero-bg-circle {
    position: absolute;

    border-radius: 50%;

    filter: blur(1px);

    pointer-events: none;
}

.circle-1 {
    width: 500px;
    height: 500px;

    top: 5%;
    left: -300px;

    background:
        radial-gradient(
            circle,
            rgba(139,92,246,0.08),
            transparent 70%
        );
}

.circle-2 {
    width: 600px;
    height: 600px;

    top: 10%;
    right: -350px;

    background:
        radial-gradient(
            circle,
            rgba(6,182,212,0.06),
            transparent 70%
        );
}


/* =========================================
   ABOUT
========================================= */

.about {
    background:
        linear-gradient(
            180deg,
            #08090d,
            #0b0d12
        );
}

.about-grid {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;

    gap: 80px;

    align-items: center;
}

.about-image {
    position: relative;
}

.about-image-card {
    position: relative;

    overflow: hidden;

    border-radius: 28px;

    border: 1px solid rgba(255,255,255,0.08);
}

.about-image-card::after {
    content: "";

    position: absolute;
    inset: 0;

    background:
        linear-gradient(
            180deg,
            transparent 60%,
            rgba(0,0,0,0.35)
        );
}

.about-image-card img {
    height: 520px;

    object-fit: cover;
}

.about-experience {
    position: absolute;

    right: -30px;
    bottom: 30px;

    display: flex;
    align-items: center;
    gap: 14px;

    padding: 18px 22px;

    border-radius: 15px;

    background: #11131b;

    border: 1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 20px 50px rgba(0,0,0,0.35);
}

.about-experience strong {
    font-size: 35px;

    background: var(--gradient);

    -webkit-background-clip: text;
    background-clip: text;

    color: transparent;
}

.about-experience span {
    color: #9fa6b2;

    font-size: 12px;
    line-height: 1.4;
}

.about-content h3 {
    font-family: "Poppins", sans-serif;

    font-size: clamp(28px, 4vw, 43px);

    line-height: 1.25;

    margin-bottom: 20px;
}

.about-content > p {
    margin-bottom: 16px;

    color: #969eab;
}

.about-info {
    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 18px;

    margin: 30px 0;
}

.info-item {
    display: flex;
    flex-direction: column;

    gap: 3px;

    padding: 15px 17px;

    border: 1px solid rgba(255,255,255,0.06);

    border-radius: 12px;

    background: rgba(255,255,255,0.025);
}

.info-item span {
    color: #727986;

    font-size: 12px;
}

.info-item strong {
    font-size: 14px;
}

.info-item .available {
    color: #22c55e;
}


/* =========================================
   SKILLS
========================================= */

.skills-grid {
    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 20px;
}

.skill-card {
    padding: 26px;

    border:
        1px solid rgba(255,255,255,0.07);

    border-radius: 20px;

    background:
        rgba(255,255,255,0.025);

    transition:
        transform 0.35s ease,
        border 0.35s ease;

}

.skill-card:hover {
    transform: translateY(-8px);

    border-color:
        rgba(139,92,246,0.35);
}

.skill-icon {
    width: 53px;
    height: 53px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 20px;

    border-radius: 14px;

    background:
        rgba(139,92,246,0.1);

    color: #a78bfa;

    font-size: 24px;
}

.skill-card h3 {
    font-family: "Poppins", sans-serif;

    margin-bottom: 10px;
}

.skill-card > p {
    min-height: 72px;

    margin-bottom: 22px;

    color: #838b98;

    font-size: 13px;
}

.progress-header {
    display: flex;
    justify-content: space-between;

    margin-bottom: 8px;

    color: #777f8d;

    font-size: 11px;
}

.progress {
    height: 5px;

    overflow: hidden;

    border-radius: 100px;

    background: rgba(255,255,255,0.06);
}

.progress span {
    display: block;

    height: 100%;

    border-radius: inherit;

    background: var(--gradient);
}

.tools {
    margin-top: 55px;

    text-align: center;
}

.tools > span {
    display: block;

    margin-bottom: 20px;

    color: #727986;

    font-size: 13px;
}

.tools-list {
    display: flex;
    justify-content: center;

    flex-wrap: wrap;

    gap: 12px;
}

.tool {
    display: flex;
    align-items: center;
    gap: 8px;

    padding: 10px 15px;

    border: 1px solid rgba(255,255,255,0.06);

    border-radius: 100px;

    background: rgba(255,255,255,0.025);

    color: #a8afba;

    font-size: 13px;
}

.tool i {
    color: #9c7cff;
}


/* =========================================
   PROJECT
========================================= */

.projects {
    background: #0a0c11;
}

.projects-heading {
    display: flex;

    align-items: flex-end;
    justify-content: space-between;

    max-width: none;

    text-align: left;
}

.projects-heading h2 {
    margin-bottom: 0;
}

.view-all {
    display: inline-flex;
    align-items: center;

    gap: 8px;

    color: #a78bfa;

    font-size: 13px;
    font-weight: 600;
}

.view-all:hover {
    color: white;
}

.project-grid {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 24px;
}

.project-card {
    overflow: hidden;

    border-radius: 22px;

    border: 1px solid rgba(255,255,255,0.07);

    background: rgba(255,255,255,0.025);

    transition:
        transform 0.35s ease,
        border 0.35s ease;
}

.project-card:hover {
    transform: translateY(-8px);

    border-color:
        rgba(139,92,246,0.3);
}

.project-image {
    position: relative;

    overflow: hidden;
}

.project-image img {
    height: 270px;

    object-fit: cover;

    transition:
        transform 0.5s ease;
}

.project-card:hover .project-image img {
    transform: scale(1.08);
}

.project-overlay {
    position: absolute;

    inset: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    gap: 10px;

    opacity: 0;

    background:
        rgba(5,7,10,0.65);

    backdrop-filter: blur(5px);

    transition: opacity 0.3s ease;
}

.project-card:hover .project-overlay {
    opacity: 1;
}

.project-link {
    width: 46px;
    height: 46px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    color: white;

    background:
        rgba(255,255,255,0.1);

    border: 1px solid rgba(255,255,255,0.1);
}

.project-content {
    padding: 25px;
}

.project-category {
    display: inline-block;

    margin-bottom: 10px;

    color: #9f7aea;

    font-size: 11px;
    font-weight: 700;

    text-transform: uppercase;
    letter-spacing: 1px;
}

.project-content h3 {
    font-family: "Poppins", sans-serif;

    font-size: 21px;

    margin-bottom: 9px;
}

.project-content p {
    margin-bottom: 17px;

    color: #858c98;

    font-size: 13px;
}

.project-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
}

.project-tags span {
    padding: 5px 9px;

    border-radius: 6px;

    background: rgba(255,255,255,0.05);

    color: #858c98;

    font-size: 10px;
}


/* =========================================
   SERVICES
========================================= */

.services-grid {
    display: grid;

    grid-template-columns: repeat(4, 1fr);

    gap: 20px;
}

.service-card {
    position: relative;

    overflow: hidden;

    padding: 30px 25px;

    border-radius: 20px;

    border: 1px solid rgba(255,255,255,0.07);

    background:
        linear-gradient(
            145deg,
            rgba(255,255,255,0.04),
            rgba(255,255,255,0.018)
        );

    transition:
        transform 0.3s ease,
        border-color 0.3s ease;
}

.service-card:hover {
    transform: translateY(-8px);

    border-color:
        rgba(139,92,246,0.35);
}

.service-number {
    position: absolute;

    top: 20px;
    right: 20px;

    color: rgba(255,255,255,0.08);

    font-family: "Poppins", sans-serif;

    font-size: 40px;
    font-weight: 800;
}

.service-icon {
    width: 55px;
    height: 55px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-bottom: 24px;

    border-radius: 14px;

    background: rgba(139,92,246,0.12);

    color: #a78bfa;

    font-size: 23px;
}

.service-card h3 {
    font-family: "Poppins", sans-serif;

    margin-bottom: 12px;
}

.service-card p {
    min-height: 98px;

    color: #858c98;

    font-size: 13px;
}

.service-card a {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    margin-top: 20px;

    color: #b29aff;

    font-size: 12px;
    font-weight: 700;
}


/* =========================================
   TESTIMONIAL
========================================= */

.testimonial {
    background:
        radial-gradient(
            circle at center,
            rgba(139,92,246,0.08),
            transparent 35%
        );
}

.testimonial-card {
    max-width: 850px;

    margin: auto;

    padding: 45px;

    border-radius: 25px;

    text-align: center;

    border: 1px solid rgba(255,255,255,0.07);

    background:
        rgba(255,255,255,0.025);
}

.quote-icon {
    width: 55px;
    height: 55px;

    margin: 0 auto 25px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: rgba(139,92,246,0.1);

    color: #a78bfa;

    font-size: 22px;
}

.testimonial-card > p {
    color: #c7ccd5;

    font-family: "Poppins", sans-serif;

    font-size: clamp(17px, 3vw, 22px);

    line-height: 1.6;

    margin-bottom: 30px;
}

.client {
    display: flex;
    align-items: center;
    justify-content: center;

    gap: 12px;
}

.client img {
    width: 48px;
    height: 48px;

    border-radius: 50%;

    object-fit: cover;
}

.client div {
    display: flex;
    flex-direction: column;

    text-align: left;
}

.client strong {
    font-size: 13px;
}

.client span {
    color: #727986;

    font-size: 11px;
}


/* =========================================
   CONTACT
========================================= */

.contact-wrapper {
    display: grid;

    grid-template-columns: 0.85fr 1.15fr;

    gap: 70px;

    padding: 60px;

    border-radius: 30px;

    border: 1px solid rgba(255,255,255,0.07);

    background:
        linear-gradient(
            145deg,
            rgba(139,92,246,0.06),
            rgba(255,255,255,0.02)
        );
}

.contact-info h2 {
    font-family: "Poppins", sans-serif;

    font-size: clamp(35px, 5vw, 50px);

    line-height: 1.1;

    margin: 15px 0;
}

.contact-info > p {
    max-width: 450px;

    color: #9198a4;

    margin-bottom: 30px;
}

.contact-details {
    display: flex;
    flex-direction: column;

    gap: 17px;
}

.contact-item {
    display: flex;
    align-items: center;

    gap: 14px;
}

.contact-icon {
    width: 45px;
    height: 45px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    background: rgba(139,92,246,0.1);

    color: #a78bfa;
}

.contact-item div:last-child {
    display: flex;
    flex-direction: column;
}

.contact-item span {
    color: #6f7682;

    font-size: 11px;
}

.contact-item strong {
    font-size: 14px;
}

.contact-socials {
    display: flex;

    gap: 10px;

    margin-top: 30px;
}

.contact-socials a {
    width: 40px;
    height: 40px;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid rgba(255,255,255,0.08);

    border-radius: 10px;

    color: #9da4af;
}

.contact-socials a:hover {
    background: rgba(139,92,246,0.12);
    color: white;
}

.contact-form {
    display: flex;
    flex-direction: column;

    gap: 17px;
}

.form-row {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 17px;
}

.input-group {
    display: flex;
    flex-direction: column;

    gap: 8px;
}

.input-group label {
    color: #9ca3af;

    font-size: 12px;
    font-weight: 600;
}

.input-group input,
.input-group textarea {
    width: 100%;

    border:
        1px solid rgba(255,255,255,0.08);

    border-radius: 11px;

    background:
        rgba(255,255,255,0.035);

    color: white;

    outline: none;

    padding: 13px 15px;

    font-size: 13px;

    transition:
        border 0.3s ease,
        box-shadow 0.3s ease;
}

.input-group input:focus,
.input-group textarea:focus {
    border-color: rgba(139,92,246,0.5);

    box-shadow:
        0 0 0 3px rgba(139,92,246,0.08);
}

.input-group textarea {
    resize: vertical;

    min-height: 150px;
}

.contact-form .btn {
    align-self: flex-start;
}


/* =========================================
   FOOTER
========================================= */

.footer {
    padding-top: 75px;

    background: #06070a;

    border-top: 1px solid rgba(255,255,255,0.06);
}

.footer-top {
    display: grid;

    grid-template-columns: 1.4fr 1fr 1fr 0.8fr;

    gap: 50px;

    padding-bottom: 60px;
}

.footer-brand p {
    max-width: 300px;

    margin-top: 15px;

    color: #6f7682;

    font-size: 13px;
}

.footer-links {
    display: flex;
    flex-direction: column;

    gap: 11px;
}

.footer-links h4 {
    margin-bottom: 7px;

    font-family: "Poppins", sans-serif;

    font-size: 14px;
}

.footer-links > a {
    color: #737b87;

    font-size: 12px;

    transition: color 0.3s ease;
}

.footer-links > a:hover {
    color: white;
}

.footer-social {
    display: flex;

    gap: 8px;
}

.footer-social a {
    width: 38px;
    height: 38px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    background:
        rgba(255,255,255,0.04);

    color: #828a96;

    font-size: 13px;
}

.footer-social a:hover {
    color: white;

    background: rgba(139,92,246,0.15);
}

.footer-bottom {
    min-height: 75px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    border-top: 1px solid rgba(255,255,255,0.06);

    color: #5e6672;

    font-size: 11px;
}

.footer-bottom a {
    display: flex;
    align-items: center;

    gap: 7px;

    color: #858d99;
}

.footer-bottom a:hover {
    color: white;
}


/* =========================================
   RESPONSIVE TABLET
========================================= */

@media (max-width: 1100px) {

    .hero-container {
        gap: 40px;
    }

    .skills-grid,
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .project-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .footer-top {
        grid-template-columns: 1.5fr 1fr 1fr;
    }

    .footer-brand {
        grid-column: span 3;
    }

}


/* =========================================
   RESPONSIVE MOBILE
========================================= */

@media (max-width: 800px) {

    .section {
        padding: 80px 0;
    }

    .navbar {
        min-height: 70px;
    }

    .nav-menu {
        position: fixed;

        top: 70px;
        left: 20px;
        right: 20px;

        display: none;

        flex-direction: column;

        padding: 25px;

        border:
            1px solid rgba(255,255,255,0.08);

        border-radius: 18px;

        background:
            rgba(13,15,21,0.97);

        backdrop-filter: blur(20px);

        box-shadow:
            0 20px 50px rgba(0,0,0,0.35);
    }

    .nav-menu.active {
        display: flex;
    }

    .nav-actions .btn {
        display: none;
    }

    .menu-toggle {
        display: block;
    }

    .hero {
        padding-top: 110px;
    }

    .hero-container {
        grid-template-columns: 1fr;

        text-align: center;
    }

    .hero-content {
        order: 1;
    }

    .hero-image {
        order: 0;

        min-height: 450px;
    }

    .profile-card {
        width: min(310px, 80%);
    }

    .profile-card img {
        height: 410px;
    }

    .hero-buttons {
        justify-content: center;
    }

    .hero-social {
        justify-content: center;
    }

    .hero-description {
        margin-left: auto;
        margin-right: auto;
    }

    .card-project {
        left: 4%;
    }

    .card-experience {
        right: 4%;
    }

    .scroll-down {
        display: none;
    }

    .about-grid {
        grid-template-columns: 1fr;

        gap: 50px;
    }

    .about-image {
        max-width: 500px;

        margin: auto;
    }

    .about-content {
        text-align: center;
    }

    .about-info {
        text-align: left;
    }

    .contact-wrapper {
        grid-template-columns: 1fr;

        gap: 45px;

        padding: 35px 25px;
    }

    .contact-info {
        text-align: center;
    }

    .contact-info > p {
        margin-left: auto;
        margin-right: auto;
    }

    .contact-details {
        align-items: flex-start;

        width: fit-content;

        margin: auto;
    }

    .contact-socials {
        justify-content: center;
    }

    .contact-form .btn {
        width: 100%;
    }

    .projects-heading {
        align-items: flex-start;
        flex-direction: column;

        gap: 20px;
    }

}


/* =========================================
   RESPONSIVE SMALL MOBILE
========================================= */

@media (max-width: 550px) {

    .container {
        width: min(
            var(--container),
            calc(100% - 28px)
        );
    }

    .hero h1 {
        font-size: 45px;
    }

    .hero h2 {
        font-size: 22px;
    }

    .hero-image {
        min-height: 400px;
    }

    .profile-card {
        width: 290px;
    }

    .profile-card img {
        height: 380px;
    }

    .floating-card {
        padding: 11px;
    }

    .floating-card i {
        width: 36px;
        height: 36px;

        font-size: 14px;
    }

    .floating-card strong {
        font-size: 15px;
    }

    .floating-card span {
        font-size: 9px;
    }

    .card-project {
        left: 0;
    }

    .card-experience {
        right: 0;
    }

    .about-info {
        grid-template-columns: 1fr;
    }

    .skills-grid,
    .services-grid,
    .project-grid {
        grid-template-columns: 1fr;
    }

    .skill-card > p,
    .service-card p {
        min-height: auto;
    }

    .project-image img {
        height: 250px;
    }

    .testimonial-card {
        padding: 30px 20px;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .footer-top {
        grid-template-columns: 1fr 1fr;

        gap: 35px;
    }

    .footer-brand {
        grid-column: span 2;
    }

    .footer-bottom {
        min-height: 90px;

        flex-direction: column;
        justify-content: center;

        gap: 8px;

        text-align: center;
    }

}
    </style>
</head>

<body>

    
<x-navbar></x-navbar>

    <main>

        <!-- =========================
             HERO
        ========================== -->
        <section class="hero section" id="home">

            <div class="hero-bg-circle circle-1"></div>
            <div class="hero-bg-circle circle-2"></div>

            <div class="container hero-container">

                <div class="hero-content">

                    <div class="hero-badge">
                        <span class="status-dot"></span>
                        Available for freelance
                    </div>

                    <p class="hero-small-title">
                        Hello, I'm
                    </p>
@props(['nama'])

                    <h1>
                        {{$nama}}
                    </h1>

                    <h2>
                        Creative
                        <span class="typing-text">Web Developer</span>
                    </h2>

                    <p class="hero-description">
                        Saya membangun website modern, cepat, responsif,
                        dan memiliki pengalaman pengguna yang menarik.
                        Fokus saya adalah mengubah ide menjadi produk digital
                        yang memiliki nilai.
                    </p>

                    <div class="hero-buttons">

                        <a href="#projects" class="btn">
                            View My Work
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="#contact" class="btn btn-outline">
                            Contact Me
                        </a>

                    </div>

                    <div class="hero-social">

                        <a href="#" aria-label="Github">
                            <i class="fa-brands fa-github"></i>
                        </a>

                        <a href="#" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <a href="#" aria-label="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                        <a href="#" aria-label="Twitter">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>

                    </div>

                </div>

                <div class="hero-image">

                    <div class="image-glow"></div>

                    <div class="profile-card">

                        <div class="profile-decoration decoration-1"></div>
                        <div class="profile-decoration decoration-2"></div>

                        <img
                            src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=80"
                            alt="Profile"
                        >

                    </div>

                    <div class="floating-card card-project">
                        <i class="fa-solid fa-code"></i>

                        <div>
                            <strong>50+</strong>
                            <span>Projects</span>
                        </div>
                    </div>

                    <div class="floating-card card-experience">
                        <i class="fa-solid fa-award"></i>

                        <div>
                            <strong>3+</strong>
                            <span>Years Experience</span>
                        </div>
                    </div>

                </div>

            </div>

            <div class="scroll-down">
                <span>Scroll Down</span>
                <i class="fa-solid fa-arrow-down"></i>
            </div>

        </section>


        <!-- =========================
             ABOUT
        ========================== -->
        <section class="about section" id="about">

            <div class="container">

                <div class="section-heading">
                    <span class="section-subtitle">ABOUT ME</span>

                    <h2>
                        Tentang <span>Saya</span>
                    </h2>

                    <p>
                        Sedikit cerita tentang perjalanan dan pengalaman saya.
                    </p>
                </div>

                <div class="about-grid">

                    <div class="about-image">

                        <div class="about-image-card">

                            <img
                                src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&w=900&q=80"
                                alt="Workspace"
                            >

                        </div>

                        <div class="about-experience">
                            <strong>03+</strong>
                            <span>Years<br>Experience</span>
                        </div>

                    </div>

                    <div class="about-content">

                        <h3>
                            Saya membuat pengalaman digital
                            yang <span>bermakna.</span>
                        </h3>

                        <p>
                            Saya adalah seorang Web Developer yang memiliki
                            ketertarikan pada teknologi, desain, dan pengalaman
                            pengguna. Saya senang membuat website yang bukan
                            hanya terlihat bagus tetapi juga memiliki performa
                            yang baik.
                        </p>

                        <p>
                            Dalam setiap project, saya selalu memperhatikan
                            detail, struktur kode, responsive design,
                            accessibility, dan user experience.
                        </p>

                        <div class="about-info">

                            <div class="info-item">
                                <span>Nama</span>
                                <strong>Muhammad Rizky</strong>
                            </div>

                            <div class="info-item">
                                <span>Email</span>
                                <strong>hello@email.com</strong>
                            </div>

                            <div class="info-item">
                                <span>Lokasi</span>
                                <strong>Indonesia</strong>
                            </div>

                            <div class="info-item">
                                <span>Freelance</span>
                                <strong class="available">
                                    Available
                                </strong>
                            </div>

                        </div>

                        <a href="#" class="btn">
                            Download CV
                            <i class="fa-solid fa-download"></i>
                        </a>

                    </div>

                </div>

            </div>

        </section>


        <!-- =========================
             SKILLS
        ========================== -->
        <section class="skills section" id="skills">

            <div class="container">

                <div class="section-heading">
                    <span class="section-subtitle">MY EXPERTISE</span>

                    <h2>
                        Skills & <span>Tools</span>
                    </h2>

                    <p>
                        Teknologi yang saya gunakan untuk membangun produk
                        digital.
                    </p>
                </div>


                <div class="skills-grid">

                    <div class="skill-card">

                        <div class="skill-icon">
                            <i class="fa-brands fa-html5"></i>
                        </div>

                        <h3>HTML5</h3>

                        <p>
                            Semantic, accessible, dan struktur website
                            yang terorganisir.
                        </p>

                        <div class="skill-progress">
                            <div class="progress-header">
                                <span>Proficiency</span>
                                <span>95%</span>
                            </div>

                            <div class="progress">
                                <span style="width: 95%;"></span>
                            </div>
                        </div>

                    </div>


                    <div class="skill-card">

                        <div class="skill-icon">
                            <i class="fa-brands fa-css3-alt"></i>
                        </div>

                        <h3>CSS3</h3>

                        <p>
                            Modern UI, responsive design, animation,
                            dan layout kompleks.
                        </p>

                        <div class="skill-progress">
                            <div class="progress-header">
                                <span>Proficiency</span>
                                <span>92%</span>
                            </div>

                            <div class="progress">
                                <span style="width: 92%;"></span>
                            </div>
                        </div>

                    </div>


                    <div class="skill-card">

                        <div class="skill-icon">
                            <i class="fa-brands fa-js"></i>
                        </div>

                        <h3>JavaScript</h3>

                        <p>
                            Interactive interface, DOM manipulation,
                            dan web application.
                        </p>

                        <div class="skill-progress">
                            <div class="progress-header">
                                <span>Proficiency</span>
                                <span>88%</span>
                            </div>

                            <div class="progress">
                                <span style="width: 88%;"></span>
                            </div>
                        </div>

                    </div>


                    <div class="skill-card">

                        <div class="skill-icon">
                            <i class="fa-brands fa-react"></i>
                        </div>

                        <h3>React</h3>

                        <p>
                            Membuat aplikasi web modern dengan component
                            architecture.
                        </p>

                        <div class="skill-progress">
                            <div class="progress-header">
                                <span>Proficiency</span>
                                <span>85%</span>
                            </div>

                            <div class="progress">
                                <span style="width: 85%;"></span>
                            </div>
                        </div>

                    </div>

                </div>


                <div class="tools">

                    <span>Tools I Use</span>

                    <div class="tools-list">

                        <div class="tool">
                            <i class="fa-brands fa-git-alt"></i>
                            Git
                        </div>

                        <div class="tool">
                            <i class="fa-brands fa-github"></i>
                            GitHub
                        </div>

                        <div class="tool">
                            <i class="fa-brands fa-figma"></i>
                            Figma
                        </div>

                        <div class="tool">
                            <i class="fa-brands fa-node-js"></i>
                            Node.js
                        </div>

                        <div class="tool">
                            <i class="fa-solid fa-database"></i>
                            MySQL
                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- =========================
             PROJECTS
        ========================== -->
        <section class="projects section" id="projects">

            <div class="container">

                <div class="section-heading projects-heading">

                    <div>
                        <span class="section-subtitle">
                            MY WORK
                        </span>

                        <h2>
                            Featured <span>Projects</span>
                        </h2>
                    </div>

                    <a href="#" class="view-all">
                        View All
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>


                <div class="project-grid">

                    <!-- Project 1 -->
                    <article class="project-card">

                        <div class="project-image">

                            <img
                                src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80"
                                alt="E-Commerce Project"
                            >

                            <div class="project-overlay">

                                <a href="#" class="project-link">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>

                                <a href="#" class="project-link">
                                    <i class="fa-brands fa-github"></i>
                                </a>

                            </div>

                        </div>

                        <div class="project-content">

                            <span class="project-category">
                                Web Development
                            </span>

                            <h3>
                                Modern E-Commerce
                            </h3>

                            <p>
                                Platform e-commerce modern dengan
                                sistem katalog produk dan checkout.
                            </p>

                            <div class="project-tags">
                                <span>HTML</span>
                                <span>CSS</span>
                                <span>JavaScript</span>
                            </div>

                        </div>

                    </article>


                    <!-- Project 2 -->
                    <article class="project-card">

                        <div class="project-image">

                            <img
                                src="https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&w=1200&q=80"
                                alt="Dashboard Project"
                            >

                            <div class="project-overlay">

                                <a href="#" class="project-link">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>

                                <a href="#" class="project-link">
                                    <i class="fa-brands fa-github"></i>
                                </a>

                            </div>

                        </div>

                        <div class="project-content">

                            <span class="project-category">
                                UI / UX Design
                            </span>

                            <h3>
                                Finance Dashboard
                            </h3>

                            <p>
                                Dashboard keuangan dengan visualisasi data
                                dan interface yang clean.
                            </p>

                            <div class="project-tags">
                                <span>Figma</span>
                                <span>UI/UX</span>
                                <span>Prototype</span>
                            </div>

                        </div>

                    </article>


                    <!-- Project 3 -->
                    <article class="project-card">

                        <div class="project-image">

                            <img
                                src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80"
                                alt="Analytics Project"
                            >

                            <div class="project-overlay">

                                <a href="#" class="project-link">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>

                                <a href="#" class="project-link">
                                    <i class="fa-brands fa-github"></i>
                                </a>

                            </div>

                        </div>

                        <div class="project-content">

                            <span class="project-category">
                                Web Application
                            </span>

                            <h3>
                                Analytics Dashboard
                            </h3>

                            <p>
                                Dashboard analytics untuk menampilkan
                                data bisnis secara realtime.
                            </p>

                            <div class="project-tags">
                                <span>React</span>
                                <span>API</span>
                                <span>Node.js</span>
                            </div>

                        </div>

                    </article>

                </div>

            </div>

        </section>


        <!-- =========================
             SERVICES
        ========================== -->
        <section class="services section" id="services">

            <div class="container">

                <div class="section-heading">

                    <span class="section-subtitle">
                        WHAT I DO
                    </span>

                    <h2>
                        My <span>Services</span>
                    </h2>

                    <p>
                        Beberapa layanan yang dapat saya bantu.
                    </p>

                </div>


                <div class="services-grid">

                    <div class="service-card">

                        <div class="service-number">
                            01
                        </div>

                        <div class="service-icon">
                            <i class="fa-solid fa-code"></i>
                        </div>

                        <h3>
                            Web Development
                        </h3>

                        <p>
                            Membangun website modern, cepat, responsif,
                            dan scalable untuk bisnis maupun personal.
                        </p>

                        <a href="#contact">
                            Learn More
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>


                    <div class="service-card">

                        <div class="service-number">
                            02
                        </div>

                        <div class="service-icon">
                            <i class="fa-solid fa-pen-ruler"></i>
                        </div>

                        <h3>
                            UI/UX Design
                        </h3>

                        <p>
                            Mendesain user interface yang menarik dengan
                            fokus pada pengalaman pengguna.
                        </p>

                        <a href="#contact">
                            Learn More
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>


                    <div class="service-card">

                        <div class="service-number">
                            03
                        </div>

                        <div class="service-icon">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>

                        <h3>
                            Responsive Design
                        </h3>

                        <p>
                            Membuat website yang dapat tampil optimal
                            di desktop, tablet, maupun smartphone.
                        </p>

                        <a href="#contact">
                            Learn More
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>


                    <div class="service-card">

                        <div class="service-number">
                            04
                        </div>

                        <div class="service-icon">
                            <i class="fa-solid fa-gauge-high"></i>
                        </div>

                        <h3>
                            Website Optimization
                        </h3>

                        <p>
                            Meningkatkan performa website agar lebih cepat,
                            efisien, dan nyaman digunakan.
                        </p>

                        <a href="#contact">
                            Learn More
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </section>


        <!-- =========================
             TESTIMONIAL
        ========================== -->
        <section class="testimonial section">

            <div class="container">

                <div class="section-heading">

                    <span class="section-subtitle">
                        TESTIMONIAL
                    </span>

                    <h2>
                        What Clients <span>Say</span>
                    </h2>

                </div>


                <div class="testimonial-card">

                    <div class="quote-icon">
                        <i class="fa-solid fa-quote-left"></i>
                    </div>

                    <p>
                        "Sangat puas bekerja sama. Website yang dibuat
                        terlihat profesional, cepat, dan sesuai dengan
                        kebutuhan bisnis kami."
                    </p>

                    <div class="client">

                        <img
                            src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=200&q=80"
                            alt="Client"
                        >

                        <div>
                            <strong>Sarah Anderson</strong>
                            <span>CEO, Creative Studio</span>
                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- =========================
             CONTACT
        ========================== -->
        <section class="contact section" id="contact">

            <div class="container">

                <div class="contact-wrapper">

                    <div class="contact-info">

                        <span class="section-subtitle">
                            GET IN TOUCH
                        </span>

                        <h2>
                            Let's work together
                        </h2>

                        <p>
                            Punya project atau ide yang ingin diwujudkan?
                            Jangan ragu untuk menghubungi saya.
                        </p>

                        <div class="contact-details">

                            <div class="contact-item">

                                <div class="contact-icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>

                                <div>
                                    <span>Email</span>
                                    <strong>
                                        hello@email.com
                                    </strong>
                                </div>

                            </div>


                            <div class="contact-item">

                                <div class="contact-icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>

                                <div>
                                    <span>Phone</span>
                                    <strong>
                                        +62 812 3456 7890
                                    </strong>
                                </div>

                            </div>


                            <div class="contact-item">

                                <div class="contact-icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>

                                <div>
                                    <span>Location</span>
                                    <strong>
                                        Indonesia
                                    </strong>
                                </div>

                            </div>

                        </div>


                        <div class="contact-socials">

                            <a href="#">
                                <i class="fa-brands fa-github"></i>
                            </a>

                            <a href="#">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>

                            <a href="#">
                                <i class="fa-brands fa-instagram"></i>
                            </a>

                            <a href="#">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>

                        </div>

                    </div>


                    <form class="contact-form">

                        <div class="form-row">

                            <div class="input-group">
                                <label for="name">
                                    Your Name
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    placeholder="John Doe"
                                    required
                                >
                            </div>


                            <div class="input-group">
                                <label for="email">
                                    Your Email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    placeholder="john@email.com"
                                    required
                                >
                            </div>

                        </div>


                        <div class="input-group">

                            <label for="subject">
                                Subject
                            </label>

                            <input
                                type="text"
                                id="subject"
                                placeholder="Project discussion"
                                required
                            >

                        </div>


                        <div class="input-group">

                            <label for="message">
                                Message
                            </label>

                            <textarea
                                id="message"
                                rows="6"
                                placeholder="Tell me about your project..."
                                required
                            ></textarea>

                        </div>


                        <button type="submit" class="btn">
                            Send Message
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>

                    </form>

                </div>

            </div>

        </section>

    </main>


    <!-- =========================
         FOOTER
    ========================== -->
    <footer class="footer">

        <div class="container">

            <div class="footer-top">

                <div class="footer-brand">

                    <a href="#home" class="logo">
                        Port<span>folio.</span>
                    </a>

                    <p>
                        Creating meaningful digital experiences
                        through design and technology.
                    </p>

                </div>


                <div class="footer-links">

                    <h4>Quick Links</h4>

                    <a href="#home">Home</a>
                    <a href="#about">About</a>
                    <a href="#projects">Projects</a>
                    <a href="#contact">Contact</a>

                </div>


                <div class="footer-links">

                    <h4>Services</h4>

                    <a href="#services">Web Development</a>
                    <a href="#services">UI/UX Design</a>
                    <a href="#services">Responsive Design</a>
                    <a href="#services">Optimization</a>

                </div>


                <div class="footer-links">

                    <h4>Follow Me</h4>

                    <div class="footer-social">

                        <a href="#">
                            <i class="fa-brands fa-github"></i>
                        </a>

                        <a href="#">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>

                        <a href="#">
                            <i class="fa-brands fa-instagram"></i>
                        </a>

                        <a href="#">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>

                    </div>

                </div>

            </div>


            <div class="footer-bottom">

                <p>
                    © 2026 Muhammad Rizky. All rights reserved.
                </p>

                <a href="#home">
                    Back to top
                    <i class="fa-solid fa-arrow-up"></i>
                </a>

            </div>

        </div>

    </footer>


    <!-- =========================
         SCRIPT NAVBAR
    ========================== -->
    <script>

        const menuToggle = document.getElementById("menu-toggle");
        const navMenu = document.getElementById("nav-menu");
        const navLinks = document.querySelectorAll(".nav-link");

        menuToggle.addEventListener("click", () => {

            navMenu.classList.toggle("active");

            const icon = menuToggle.querySelector("i");

            if (navMenu.classList.contains("active")) {
                icon.classList.remove("fa-bars");
                icon.classList.add("fa-xmark");
            } else {
                icon.classList.remove("fa-xmark");
                icon.classList.add("fa-bars");
            }

        });


        navLinks.forEach(link => {

            link.addEventListener("click", () => {

                navMenu.classList.remove("active");

                const icon = menuToggle.querySelector("i");

                icon.classList.remove("fa-xmark");
                icon.classList.add("fa-bars");

            });

        });


        // Active navbar saat scrolling
        window.addEventListener("scroll", () => {

            const sections = document.querySelectorAll("section");
            const scrollPosition = window.scrollY + 200;

            sections.forEach(section => {

                const top = section.offsetTop;
                const height = section.offsetHeight;
                const id = section.getAttribute("id");

                if (
                    scrollPosition >= top &&
                    scrollPosition < top + height
                ) {

                    navLinks.forEach(link => {
                        link.classList.remove("active");
                    });

                    const activeLink = document.querySelector(
                        `.nav-link[href="#${id}"]`
                    );

                    if (activeLink) {
                        activeLink.classList.add("active");
                    }

                }

            });

        });


        // Form demo
        const contactForm = document.querySelector(".contact-form");

        contactForm.addEventListener("submit", function(event) {

            event.preventDefault();

            alert(
                "Terima kasih! Pesan berhasil disiapkan. Hubungkan form ini ke backend/email service untuk mengirim pesan."
            );

            contactForm.reset();

        });

    </script>

</body>
</html>