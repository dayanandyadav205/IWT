<!DOCTYPE html>
<html lang="en">

<head>
    <!-- UTF-8 stands for Unicode Transformation Format – 8-bit. Unicode: A universal library that assigns a unique number (called a code point) to nearly every character, symbol, and emoji in all world languages. -->
    <meta charset="UTF-8">

    <!-- Define a description of your web page: -->

    <meta name="description" content="IWT5 is an educational web development and programming resource platform created by Dayanand Yadav, an Assistant Professor in the Computer Science & Engineering Department at Chameli Devi Group of Institutions (CDGI) in Indore, India.">

    <!-- Define keywords for search engines: -->

    <meta name="keywords" content="HTML, CSS, JavaScript, PHP, MySQL">

    <!-- Define the author of a page: -->

    <meta name="author" content="Dayanand Yadav">
    <!-- Refresh document every 30 seconds: -->

    <!-- <meta http-equiv="refresh" content="30"> -->
    <!-- Setting the viewport to make your website look good on all devices: -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HOME</title>

</head>

<body>
    <?php include './include/header.php'; ?>
    <!-- This is main section -->

    <div class="aside-main">

        <aside>
            <div class="myprofile">
                <div class="myimage">
                    <img src="images\dayanand.jpg" alt="">
                </div>

                <div class="myintro">
                    <p>
                        I am Dayanand Yadav, working as an Assistant Professor in
                        Computer Science & Engineering Department in
                        Chameli Devi Group of Institutions, Indore </p>
                </div>

                <div class="mylinks">
                    <h4>My links</h4>
                    <a href="https://github.com/dayanandyadav205" target="_blank"><img src="/images/github.jpg"
                            alt="My GitHub page"></a>
                    <a href="https://www.linkedin.com/in/dayanandyadav205/" target="_blank"><img src="/images/linkedin.jpg"
                            alt="My Linkedin page"></a>
                </div>
            </div>
        </aside>

        <main>
            <div class="cdgi-img">
                <img src="/images/cdgi.jpg" alt="CDGI">
            </div>

            <article class="article1">
                <h1>Internet & Web Technology</h1>
                <p>IWT5 is an educational web development and programming resource platform created by Dayanand
                    Yadav, an Assistant Professor in the Computer Science & Engineering Department at Chameli Devi
                    Group of Institutions (CDGI) in Indore, India.</p>
            </article>

            <article class="article2">
                <article class="article2-child">
                    <p>Done</p>
                </article>
                <h1>HTML</h1>
                <p>The structural backbone of the web. HTML is used to define and arrange elements on a webpage,
                    such as paragraphs, headers, links, and forms.</p>
            </article>

            <article class="article3">
                <h1>CSS</h1>
                <p>The design and presentation layer. CSS controls how HTML elements look by managing layouts,
                    colors, fonts, spacing, and responsive behaviors across devices.</p>
            </article>

            <article class="article4">
                <h1>JS</h1>
                <p>The interactive behavior engine. JavaScript runs primarily in the client browser, handling
                    complex user interactions, data validation, animations, and dynamic content updates.</p>
            </article>

            <article class="article5">
                <h1>PHP</h1>
                <p>A server-side scripting language. PHP processes incoming data from forms, communicates with
                    databases, and dynamically generates customized HTML before it reaches the browser.</p>
            </article>

            <article class="article6">
                <h1>MySQL</h1>
                <p>The structural relational database management system. MySQL securely stores, retrieves, and
                    organizes data like user profiles, application content, and transaction histories.</p>
            </article>
        </main>
    </div>


    <?php include './include/footer.php'; ?>
</body>

</html>