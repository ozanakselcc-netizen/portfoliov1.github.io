<?php require_once 'data/projets.php'; ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>PF Home</title>
        <link rel="stylesheet" href="CSS/PFStyleSheet.css">
    </head>

    <body>
        <nav>
            <div id="test">
                <h1>Portfolio de <span id="prenom">Ozan-Aksel</span> <span id="nom">Can-Correia</span></h1>
            </div>
            <div>
                <ul>
                    <li><a href="#MoiH">Qui suis-je?</a></li>
                    <li><a href="#AccueilH">Accueil</a></li>
                    <li><a href="#ParcoursH">Mon parcours</a></li>
                    <li><a href="#CompétencesH">Compétences</a></li>
                    <li><a href="#ProjetsH">Mes projets</a></li>
                    <li><a href="#CVH">Mon CV</a></li>
                    <li><a href="#ContactH">Me contacter</a></li>
                </ul>
            </div>
        </nav>
        <main>
            <div id="h">
                <section id="Moi">
                    <span id="MoiH"></span>
                    <h2>Qui suis-je ?</h2>
                    <p>Je suis <span class="important">étudiant</span> à l'IUT2 de Grenoble, vivant à <span class="important">Valence</span><br>J'ai toujours été <span class="important">fasciné par la programmation</span> : Lorsque j'étais au collège, je créais des petits jeux sur Scratch car j'étais intimidé par les autres langages de programmation.<br>Au lycée, j'ai commencé à <span class="important">modifier le code de jeux</span> auxquels je jouais, tel Minecraft, majoritairement des fichiers de configuration, ce qui m'a permi de ma familiariser avec le json. Avec la classe de NSI j'ai découvert python, ce qui me servi de bases pour la suite.<br><br>Par la suite j'ai <span class="important">créé des mini-jeux</span>  dans Minecraft à l'aide de portes logiques en redstone et de mcFunctions, et plus tard des Datapacks, que j'ai rapidement maîtrisées, ce qui fut mes premiers langages de programmation où je pouvais non seulement modifier un programme, mais en créer un de toutes pièces.<br><br>À l'Esisar, j'ai appris à programmer en C, et ce fut sans suprise que lorsque le Java me fut introduit à l'IUT2 je puisse très vite le manier avec facilité.<br>Depuis que je suis à l'IUT2, je parviens à <span class="important">maîtriser certains langages en autodidacte</span>, comme le json ou le mcfunction, alors j'envisage de rejoindre une entreprise à la fin de mes études à l'IUT2, et de <span class="important">continuer à apprendre à ma vitesse</span> le reste de l'univers de la programmation.</p>
                </section>
                <section id="Accueil">
                    <span id="AccueilH"></span>
                    <h2>Mes loisirs :</h2>
                    <p>Je suis fasciné par <span class="important">Minecraft</span>, mais j'aime aussi les jeux vidéos de stratégie et les Tower Defense,<br>Mais c'est la <span class="important">lecture</span> qui m'accompagne depuis plus de huit ans pour égayer mes soirées.<br>Les <span class="important">jeux de rôles</span> sont égalements un de mes passe-temps, même si je trouve de moins en moins de temps à y consacrer.<br><span class="important">Créer des jeux</span>, ou mini-jeux, souvent dans Minecraft, afin d'y jouer avec mes proches, représente surement le passe-temps auquel je consacre le plus de temps, mais le sentiment d'épanouissement personnel lorsqu'un projet est apprécié de tous le vaut largement.<br>De plus, <span class="important">corriger des bugs</span> ou autres failles sur mes jeux représente un défi que j'adore relever lorsque l'occasion se présente.</p>
                </section>
                <section id="Parcours">
                    <span id="ParcoursH"></span>
                    <h2>Mon parcours :</h2>
                    <ol>
                        <li><p>Baccalauréat</p><a href="https://ind-valence.fr/">IND-Valence</a></li>
                        <li><p>CPGE - INP</p><a href="https://esisar.grenoble-inp.fr/">Esisar-Valence</a></li>
                        <li><p>BUT Informatique</p><a href="https://iut2.univ-grenoble-alpes.fr/">IUT2-Grenoble</a></li>
                    </ol>
                    <div>
                        <p>IND<br>2021 - 2024</p>
                        <p>Ésisar<br>2024 - 2026</p>
                        <p>IUT2<br>2026+</p>
                    </div>
                </section>
            </div>
            <div id="m">
                <section id="Compétences">
                    <span id="CompétencesH"></span>
                    <h2>Qu'est-ce que je sais faire ?</h2>
                    <div>
                        <h3>Développement Web et Données</h3>
                        <p class="skill" data-skill="html5">HTML</p>
                        <p class="skill" data-skill="css3">CSS</p>
                        <p class="skill" data-skill="php">PHP</p>
                        <p class="skill" data-skill="json">JSON</p>
                    </div>
                    <div>
                        <h3>Développement Logiciel et Système</h3>
                        <p class="skill" data-skill="java">Java</p>
                        <p class="skill" data-skill="haskell">Haskell</p>
                        <p class="skill" data-skill="C">C</p>
                    </div>
                    <div>
                        <h3>Scripting et Automatisation</h3>
                        <p class="skill" data-skill="shell">Shell</p>
                        <p class="skill" data-skill="mcf">MCFunction</p>
                    </div>
                    <div>
                        <h3>Conception et Méthodologie</h3>
                        <p class="skill" data-skill="UML">Modélisation UML</p>
                    </div>
                    <div>
                        <h3>Langues</h3>
                        <p class="skill" data-skill="fr">Français langue maternelle</p>
                        <p class="skill" data-skill="en">Anglais : Courant/Professionel - C1 (TOEIC à 960/990)</p>
                    </div>
                </section>
                <section id="Projets">
                    <span id="ProjetsH"></span>
                    <?php foreach ($projets as $projet): ?>
                        
                        <?php $skillList = !empty($projet['logos']) ? implode(' ', $projet['logos']) : ''; ?>

                        <div class="projet-c" data-skills="<?= htmlspecialchars($skillList) ?>">
                            <header class="header-c">
                                <h2><?= htmlspecialchars($projet['titre']) ?></h2>
                            </header>

                            <figure class="fig-c">
                                <img src="assets/preview/<?= htmlspecialchars($projet['image']) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
                            </figure>

                            <article class="art-c">
                                <p><?= htmlspecialchars($projet['description'] ?: 'Aucune description n\'est disponible, veuillez nous excuser') ?></p>
                            </article>

                            <footer class="footer-c">
                                <?php if (!empty($projet['logos'])): ?>
                                    <div class="imag-c">
                                        <?php foreach ($projet['logos'] as $logo): ?>
                                            <img src="assets/logos/logo_<?= htmlspecialchars($logo) ?>.jpg"
                                                alt="Logo <?= htmlspecialchars($logo) ?>"
                                                title="<?= strtoupper(htmlspecialchars($logo)) ?>"
                                                class="comp-logo">
                                        <?php endforeach;  ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($projet['lien_plus']) || !empty($projet['lien_code'])): ?>
                                    <div class="liens-c">

                                        <?php if (!empty($projet['lien_plus'])): ?>
                                            <a href="<?= htmlspecialchars($projet['lien_plus']) ?>" class="savoirplus">En savoir plus</a>
                                        <?php else: ?>
                                            <span></span>
                                        <?php endif; ?>

                                        <?php if (!empty($projet['lien_code'])): ?>
                                            <a href="<?= htmlspecialchars($projet['lien_code']) ?>" class="code-c">Code source</a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </footer>
                        </div>
                    <?php endforeach; ?>
                </section>
            </div>
            <div id="b">
                <section id="CV">
                    <span id="CVH"></span>
                    <h3>Lien vers mon CV [En cours de rénovation]</h3>
                </section>
                <section id="Contact">
                    <span id="ContactH"></span>
                    <h2>Me contacter</h2>
                    <form action="PHPForm/traitement.php" method="POST">
                        <div>
                            <label for="nomF">Nom :</label>
                            <input type="text" name="nom" id="nomF" required placeholder="Votre nom...">
                        </div>
                        <div>
                            <label for="prenomF">Prenom :</label>
                            <input type="text" name="prenom" id="prenomF" required placeholder="Votre prénom...">
                        </div>
                        <div>
                            <label for="mailF">E-mail :</label>
                            <input type="email" name="mail" id="mailF" required placeholder="Adresse mail à joindre...">
                        </div>
                        <div>
                            <label for="numTelF">Numéro de Téléphone :</label>
                            <input type="tel" name="numTel" id="numTelF" required placeholder="Numéro pour prendre contact...">
                        </div>
                        <div id="comple">
                            <label for="msgF">Informations complémentaires à transmettre :</label>
                            <textarea name="msg" id="msgF" rows="6" cols="80" placeholder="Vous pouvez renseigner des informations supplémentaires ici."></textarea>
                        </div>
                        <input type="submit" name="fin" id="fin">
                    </form>
                </section>
            </div>
        </main>
        <footer>
            <h2>Utilisation d'IA :</h2>
            <p>Les images utilisées dans la section projet ont été générées par IA</p>
        </footer>
    </body>
</html>