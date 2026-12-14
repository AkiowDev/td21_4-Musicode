USE musicode;

INSERT INTO Utilisateur(Id_User, Nom_User, Prenom_User, Mail_User, MDP_User) VALUES
    (1, 'Rousseau', 'Matheo', 'mathrouss@exemple.com', '$2y$10$CpRgDu5EI0KvoSp4wyrxnu9PUgK7BGroiIWtad.WFS6LsTz6EUN8S'),
    (2, 'Rousseau', 'Matheo', 'mathrouss.clone@exemple.com', '$2y$10$xSDxwJRSfrfNH4ZCjNcrp.qU.y.cFWo27cnEY22Ua1HQz2//GCzw2');

INSERT INTO Collection(Id_Col, Id_User) VALUES
    (1, 1),
    (2, 2),
    (3, NULL);

INSERT INTO musique(Id_Mus, Nom_Mus, Auteur_Mus, Duree_Mus, Album_Mus) VALUES
    (1, "Blinding Lights", "The Weeknd", 200, "After Hours"),
    (2, "Shape of you", "Ed Sheeran", 233, "Divide"),
    (3, "Sweater Weather", "The Neighbourhood", 240, "I love you"),
    (4, "Starboy", "The Weeknd, Daft Punk", 230, ''),
    (5, "As it was", "Harry Styles", 167, "Harry's House"),
    (6, "Someone you loved", "Lewis Capaldi", 182, "Divinely Uninspired to a Hellish Extent"),
    (7, "Sunflower", "Post Malone, Swae Lee", 158, "Spider-Man: Into the Spider-Verse (BO) & Hollywood's Bleeding"),
    (8, "One dance", "Drake, Wizkid, Kyla", 174, "Views"),
    (9, "Perfect", "Ed Sheeran", 264, "Divide"),
    (10, "Stay", "The Kid LAROI, Justin Bieber", 141, "F*ck Love 3: Over You");

INSERT INTO Contenu(Id_Col, Id_Mus) VALUES
    (1, 1),
    (1, 9),
    (1, 5);

INSERT INTO Note(Id_User, Id_Mus, Note_Mus) VALUES
    (1, 1, 4),
    (1, 5, 5),
    (1, 9, 4),
    (1, 10, 1);