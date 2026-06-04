-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 26 mars 2026 à 15:12
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet_php`
--

-- --------------------------------------------------------

--
-- Structure de la table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `director` varchar(255) NOT NULL,
  `actors` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `genre` enum('dramatique','comedie','action','') NOT NULL,
  `sinopsis` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `movies`
--

INSERT INTO `movies` (`id`, `title`, `director`, `actors`, `price`, `genre`, `sinopsis`, `image`) VALUES
(1, 'Inception', 'Christopher Nolan', 'Leonardo DiCaprio, Joseph Gordon-Levitt, Elliot Page', 15, 'action', 'Un voleur specialiste de l extraction de secrets dans les reves accepte une mission visant a implanter une idee dans l esprit d un homme d affaires.', 'https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg'),
(2, 'Mad Max: Fury Road', 'George Miller', 'Tom Hardy, Charlize Theron, Nicholas Hoult', 14, 'action', 'Dans un desert post-apocalyptique, Max aide Furiosa a fuir un tyran avec plusieurs femmes prisonnieres.', 'https://image.tmdb.org/t/p/w500/8tZYtuWezp8JbcsvHYO0O46tFbo.jpg'),
(3, 'John Wick', 'Chad Stahelski', 'Keanu Reeves, Michael Nyqvist, Alfie Allen', 13, 'action', 'Un ancien tueur a gages reprend les armes apres un drame personnel et se lance dans une vengeance implacable.', 'https://image.tmdb.org/t/p/w500/fZPSd91yGE9fCcCe6OoQr6E3Bev.jpg'),
(4, 'Gladiator', 'Ridley Scott', 'Russell Crowe, Joaquin Phoenix, Connie Nielsen', 16, 'action', 'Un general romain trahi devient gladiateur et cherche a se venger de l homme qui a detruit sa famille.', 'https://image.tmdb.org/t/p/w500/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg'),
(5, 'Die Hard', 'John McTiernan', 'Bruce Willis, Alan Rickman, Bonnie Bedelia', 12, 'action', 'Un policier de New York affronte seul un groupe de terroristes dans un gratte-ciel de Los Angeles.', 'https://image.tmdb.org/t/p/w500/yFihWxQcmqcaBR31QM6Y8gT6aYV.jpg'),
(6, 'The Dark Knight', 'Christopher Nolan', 'Christian Bale, Heath Ledger, Aaron Eckhart', 17, 'action', 'Batman tente de stopper le Joker, un criminel anarchique qui plonge Gotham dans le chaos.', 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg'),
(7, 'The Matrix', 'Lana Wachowski, Lilly Wachowski', 'Keanu Reeves, Laurence Fishburne, Carrie-Anne Moss', 15, 'action', 'Un pirate informatique decouvre que le monde qu il connait est une simulation controlee par des machines.', 'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg'),
(8, 'Casino Royale', 'Martin Campbell', 'Daniel Craig, Eva Green, Mads Mikkelsen', 14, 'action', 'James Bond doit battre un financier du terrorisme lors d une partie de poker a haut risque.', 'https://image.tmdb.org/t/p/w500/34m2tygAYBGqA9MXKhRDtzYd4MR.jpg'),
(9, 'Mission: Impossible - Fallout', 'Christopher McQuarrie', 'Tom Cruise, Henry Cavill, Rebecca Ferguson', 16, 'action', 'Ethan Hunt doit empecher une catastrophe mondiale apres une mission ayant mal tourne.', 'https://image.tmdb.org/t/p/w500/AkJQpZp9WoNdj7pLYSj1L0RcMMN.jpg'),
(10, 'The Raid', 'Gareth Evans', 'Iko Uwais, Joe Taslim, Donny Alamsyah', 12, 'action', 'Une unite d elite est piegee dans un immeuble controle par un puissant criminel.', 'https://m.media-amazon.com/images/M/MV5BMTc2NTkzOTgxOF5BMl5BanBnXkFtZTcwNTc0NTc5Mw@@._V1_SX300.jpg'),
(11, 'Terminator 2: Judgment Day', 'James Cameron', 'Arnold Schwarzenegger, Linda Hamilton, Edward Furlong', 15, 'action', 'Un cyborg protecteur est envoye pour sauver un jeune garcon menace par un modele plus avance.', 'https://m.media-amazon.com/images/M/MV5BMGU2NzRmZjUtOGUxYS00ZjdjLWEwZWItY2NlM2JhNjkxNTFmXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_SX300.jpg'),
(12, 'Skyfall', 'Sam Mendes', 'Daniel Craig, Judi Dench, Javier Bardem', 14, 'action', 'James Bond doit proteger M contre un ancien agent qui cherche a se venger du MI6.', 'https://upload.wikimedia.org/wikipedia/de/9/91/James_Bond_007-Skyfall_%28Filmlogo%29.png'),
(13, 'Top Gun: Maverick', 'Joseph Kosinski', 'Tom Cruise, Miles Teller, Jennifer Connelly', 18, 'action', 'Maverick revient former une nouvelle generation de pilotes pour une mission extremement dangereuse.', 'https://image.tmdb.org/t/p/w500/62HCnUTziyWcpDaBO2i1DX17ljH.jpg'),
(14, 'Avengers: Endgame', 'Anthony Russo, Joe Russo', 'Robert Downey Jr., Chris Evans, Scarlett Johansson', 18, 'action', 'Les Avengers restants tentent de renverser les consequences devastatrices provoquees par Thanos.', 'https://image.tmdb.org/t/p/w500/or06FN3Dka5tukK1e9sl16pB3iy.jpg'),
(15, 'Spider-Man: No Way Home', 'Jon Watts', 'Tom Holland, Zendaya, Benedict Cumberbatch', 17, 'action', 'Peter Parker fait appel a la magie pour proteger son identite, provoquant l ouverture du multivers.', 'https://image.tmdb.org/t/p/w500/1g0dhYtq4irTY1GPXvft6k4YLjm.jpg'),
(16, 'The Mask', 'Chuck Russell', 'Jim Carrey, Cameron Diaz, Peter Riegert', 11, 'comedie', 'Un employe de banque timide trouve un masque mysterieux qui libere une personnalite extravagante et surpuissante.', 'https://m.media-amazon.com/images/M/MV5BNTIwMjA4MjE1OV5BMl5BanBnXkFtZTcwOTY1MTMyMQ@@._V1_SX300.jpg'),
(17, 'Superbad', 'Greg Mottola', 'Jonah Hill, Michael Cera, Christopher Mintz-Plasse', 10, 'comedie', 'Deux lyceens inseparables vivent une serie de situations absurdes avant leur entree a l universite.', 'https://m.media-amazon.com/images/M/MV5BMTc2NjIyMjg2NF5BMl5BanBnXkFtZTcwMDA4MDE3MQ@@._V1_SX300.jpg'),
(18, 'The Hangover', 'Todd Phillips', 'Bradley Cooper, Ed Helms, Zach Galifianakis', 12, 'comedie', 'Apres une nuit de folie a Las Vegas, trois amis doivent reconstituer leurs souvenirs pour retrouver le futur marie.', 'https://www.google.com/url?sa=t&source=web&rct=j&url=https%3A%2F%2Fwww.amazon.fr%2FThe-Hangover%2Fdp%2FB002RABPB4&ved=0CBUQjRxqFwoTCPDfvpeyu5MDFQAAAAAdAAAAABAk&opi=89978449'),
(19, 'Step Brothers', 'Adam McKay', 'Will Ferrell, John C. Reilly, Mary Steenburgen', 10, 'comedie', 'Deux adultes immatures deviennent demi-freres et transforment leur quotidien en chaos permanent.', 'https://m.media-amazon.com/images/M/MV5BMTYwMzk4MDYxNl5BMl5BanBnXkFtZTcwMjc0OTMzMQ@@._V1_SX300.jpg'),
(20, 'Anchorman', 'Adam McKay', 'Will Ferrell, Christina Applegate, Steve Carell', 10, 'comedie', 'Un presentateur vedette des annees 1970 voit son univers bouleverse par l arrivee d une journaliste ambitieuse.', 'https://m.media-amazon.com/images/M/MV5BNDY2MTY5ZDYtNzRhZi00YTZhLTgwZmUtYzA5NTZjZWFkZGNiXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_SX300.jpg'),
(21, 'Groundhog Day', 'Harold Ramis', 'Bill Murray, Andie MacDowell, Chris Elliott', 11, 'comedie', 'Un presentateur meteo revit indefiniment la meme journee dans une petite ville de Pennsylvanie.', 'https://m.media-amazon.com/images/M/MV5BZWIxNzM5YzQtY2FmMS00Yjc3LWI1ZjUtNGVjMjMzZTIxZTIxXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_SX300.jpg'),
(22, 'Dumb and Dumber', 'Peter Farrelly, Bobby Farrelly', 'Jim Carrey, Jeff Daniels, Lauren Holly', 9, 'comedie', 'Deux amis tres naifs traversent le pays pour rendre une mallette et enchainent les catastrophes.', 'https://www.imdb.com/fr/title/tt0109686/mediaviewer/rm4157184512/?ref_=tt_ov_i'),
(23, 'Bruce Almighty', 'Tom Shadyac', 'Jim Carrey, Jennifer Aniston, Morgan Freeman', 11, 'comedie', 'Un journaliste mecontent recoit temporairement les pouvoirs divins et les utilise de facon desastreuse.', 'https://m.media-amazon.com/images/M/MV5BOTY4ODc3MTUyMy00ZWRmLThlNGItYWFlNGIwZTkzNjYxXkEyXkFqcGdeQXVyMTQxNzMzNDI@._V1_SX300.jpg'),
(24, 'Mean Girls', 'Mark Waters', 'Lindsay Lohan, Rachel McAdams, Tina Fey', 10, 'comedie', 'Une adolescente nouvelle au lycee doit survivre aux regles cruelles d un groupe de filles populaires.', 'https://m.media-amazon.com/images/M/MV5BMjIxMjgxNTk0MF5BMl5BanBnXkFtZTcwMjQ4MzMzMw@@._V1_SX300.jpg'),
(25, 'Napoleon Dynamite', 'Jared Hess', 'Jon Heder, Efren Ramirez, Jon Gries', 9, 'comedie', 'Un adolescent marginal aide son ami a se presenter aux elections scolaires dans une ambiance absurde.', 'https://m.media-amazon.com/images/M/MV5BZmQyNjNiZGItNmIxMC00YjU1LThhMGUtNGViZDRhZjU5MmI2XkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_SX300.jpg'),
(26, '21 Jump Street', 'Phil Lord, Christopher Miller', 'Jonah Hill, Channing Tatum, Brie Larson', 11, 'comedie', 'Deux jeunes policiers infiltrent un lycee pour demanteler un trafic de drogue.', 'https://m.media-amazon.com/images/M/MV5BMTg0ODk3NjQ5OF5BMl5BanBnXkFtZTcwODM3MDk1Ng@@._V1_SX300.jpg'),
(27, 'Crazy, Stupid, Love.', 'Glenn Ficarra, John Requa', 'Steve Carell, Ryan Gosling, Emma Stone', 12, 'comedie', 'Un homme divorce tente de retrouver confiance en lui grace a un seducteur experimenté.', 'https://m.media-amazon.com/images/M/MV5BMTExMTU5NTgxNTVeQTJeQWpwZ15BbWU4MDU3OTAyMDIx._V1_SX300.jpg'),
(28, 'Jumanji: Welcome to the Jungle', 'Jake Kasdan', 'Dwayne Johnson, Kevin Hart, Jack Black', 13, 'comedie', 'Quatre lyceens sont transportes dans un jeu video et doivent survivre sous forme d avatars inattendus.', 'https://image.tmdb.org/t/p/w500/bXrZ5iHBEjH7WMidbUDQ0U2xbmr.jpg'),
(29, 'Ghostbusters', 'Ivan Reitman', 'Bill Murray, Dan Aykroyd, Sigourney Weaver', 11, 'comedie', 'Trois scientifiques lancent une entreprise specialisee dans la chasse aux fantomes a New York.', 'https://image.tmdb.org/t/p/w500/VuukZLgaCrho2Ar8Scl9HtV3yD.jpg'),
(30, 'Yes Man', 'Peyton Reed', 'Jim Carrey, Zooey Deschanel, Bradley Cooper', 10, 'comedie', 'Un homme decide de dire oui a tout pour changer sa vie, avec des consequences souvent hilarantes.', 'https://m.media-amazon.com/images/M/MV5BNDc4NTcxMDc5OV5BMl5BanBnXkFtZTcwMzc4MDk1Ng@@._V1_SX300.jpg'),
(31, 'The Shawshank Redemption', 'Frank Darabont', 'Tim Robbins, Morgan Freeman, Bob Gunton', 14, 'dramatique', 'Un banquier condamne a tort se lie d amitie avec un detenue et garde espoir malgre les annees de prison.', 'https://image.tmdb.org/t/p/w500/q6y0Go1tsGEsmtFryDOJo3dEmqu.jpg'),
(32, 'Forrest Gump', 'Robert Zemeckis', 'Tom Hanks, Robin Wright, Gary Sinise', 13, 'dramatique', 'Un homme simple mais sincere traverse plusieurs decennies d histoire americaine en vivant des evenements extraordinaires.', 'https://image.tmdb.org/t/p/w500/arw2vcBveWOVZr6pxd9XTd1TdQa.jpg'),
(33, 'The Green Mile', 'Frank Darabont', 'Tom Hanks, Michael Clarke Duncan, David Morse', 14, 'dramatique', 'Un gardien de prison rencontre un detenue aux pouvoirs mysterieux dans le couloir de la mort.', 'https://m.media-amazon.com/images/M/MV5BMTUxODQwNDA1Nl5BMl5BanBnXkFtZTYwNjU3NDU2._V1_SX300.jpg'),
(34, 'Fight Club', 'David Fincher', 'Brad Pitt, Edward Norton, Helena Bonham Carter', 13, 'dramatique', 'Un employe desabuse cree avec un etranger charismatique un club secret qui echappe vite a tout controle.', 'https://image.tmdb.org/t/p/w500/pB8BM7pdSp6B6Ih7QZ4DrQ3PmJK.jpg'),
(35, 'Whiplash', 'Damien Chazelle', 'Miles Teller, J.K. Simmons, Paul Reiser', 12, 'dramatique', 'Un jeune batteur integre un prestigieux conservatoire et subit la pression extreme de son professeur.', 'https://image.tmdb.org/t/p/w500/7fn624j5lj3xTme2SgiLCeuedmO.jpg'),
(36, 'The Pursuit of Happyness', 'Gabriele Muccino', 'Will Smith, Jaden Smith, Thandie Newton', 12, 'dramatique', 'Un pere en difficulte lutte pour offrir une vie meilleure a son fils tout en poursuivant son reve professionnel.', 'https://upload.wikimedia.org/wikipedia/en/thumb/8/81/Poster-pursuithappyness.jpg/250px-Poster-pursuithappyness.jpg'),
(37, 'A Beautiful Mind', 'Ron Howard', 'Russell Crowe, Jennifer Connelly, Ed Harris', 13, 'dramatique', 'Le mathematicien John Nash doit faire face a ses troubles mentaux tout en poursuivant sa brillante carriere.', 'https://image.tmdb.org/t/p/w500/2WaWenXWKnqWbHrAFqqEGzXVvwj.jpg'),
(38, 'The Social Network', 'David Fincher', 'Jesse Eisenberg, Andrew Garfield, Justin Timberlake', 12, 'dramatique', 'La creation de Facebook bouleverse la vie de ses fondateurs entre succes, ambition et conflits juridiques.', 'https://image.tmdb.org/t/p/w500/n0ybibhJtQ5icDqTp8eRytcIHJx.jpg'),
(39, 'La La Land', 'Damien Chazelle', 'Ryan Gosling, Emma Stone, John Legend', 13, 'dramatique', 'Une actrice et un musicien tentent de concilier leurs reves artistiques et leur histoire d amour a Los Angeles.', 'https://m.media-amazon.com/images/M/MV5BN2QzNjE4NzAtYTZmNy00NWViLWE5NzctMzFiNTBkZjE2OGRmXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_SX300.jpg'),
(40, 'Manchester by the Sea', 'Kenneth Lonergan', 'Casey Affleck, Michelle Williams, Lucas Hedges', 12, 'dramatique', 'Un homme solitaire revient dans sa ville natale apres un drame familial et doit affronter son passe.', 'https://m.media-amazon.com/images/M/MV5BMTYxMjk0NDg4Ml5BMl5BanBnXkFtZTgwODkwOTgwMTI@._V1_SX300.jpg'),
(41, 'Parasite', 'Bong Joon-ho', 'Song Kang-ho, Lee Sun-kyun, Cho Yeo-jeong', 14, 'dramatique', 'Une famille pauvre s infiltre peu a peu dans le quotidien d une famille riche, jusqu au basculement.', 'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg'),
(42, 'Joker', 'Todd Phillips', 'Joaquin Phoenix, Robert De Niro, Zazie Beetz', 13, 'dramatique', 'Un homme marginalise sombre dans la folie dans une ville de Gotham en crise.', 'https://image.tmdb.org/t/p/w500/udDclJoHjfjb8Ekgsd4FDteOkCU.jpg'),
(43, 'The Pianist', 'Roman Polanski', 'Adrien Brody, Thomas Kretschmann, Frank Finlay', 13, 'dramatique', 'Un pianiste juif polonais tente de survivre a la destruction de Varsovie pendant la Seconde Guerre mondiale.', 'https://image.tmdb.org/t/p/w500/2hFvxCCWrTmCYwfy7yum0GKRi3Y.jpg'),
(44, 'Good Will Hunting', 'Gus Van Sant', 'Matt Damon, Robin Williams, Ben Affleck', 12, 'dramatique', 'Un jeune genie autodidacte doit affronter ses blessures personnelles avec l aide d un therapeute.', 'https://m.media-amazon.com/images/M/MV5BNWM1NmYyM2ItMjFkNC00OGI3LWI4ZWEtZGFkZjM4YzQ1NWUyXkEyXkFqcGdeQXVyMTkxNjUyNQ@@._V1_SX300.jpg'),
(45, 'The Truman Show', 'Peter Weir', 'Jim Carrey, Laura Linney, Ed Harris', 12, 'dramatique', 'Un homme decouvre peu a peu que toute sa vie est en realite une emission televisee.', 'https://image.tmdb.org/t/p/w500/vuza0WqY239yBXOadKlGwJsZJFE.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `purchased`
--

CREATE TABLE `purchased` (
  `userid` int(11) NOT NULL,
  `movieid` int(11) NOT NULL,
  `purchased` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `purchased`
--

INSERT INTO `purchased` (`userid`, `movieid`, `purchased`) VALUES
(4, 1, ''),
(4, 2, '');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'Jessy', 'jessy.perez@movie.com', 'chat'),
(2, 'Yanis', 'yanis.bouclette@marion.com', 'lavoisine'),
(3, 'nathan', 'nat@movie.com', '$2y$10$HltgICEAN/BQnXYAbMJpd.PIDHqU2cdj5UCtedyqD9PmY1IWdzM6y'),
(4, 'clement', 'clement@movie.com', '$2y$10$2Uz0c7E8IZdZQSoGAYsyjuv2.2gALMCYgi/bW2U5tSu0ibg1sUTpm');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `image` (`image`);

--
-- Index pour la table `purchased`
--
ALTER TABLE `purchased`
  ADD KEY `purchased_ibfk_1` (`userid`),
  ADD KEY `purchased_ibfk_2` (`movieid`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `id` (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `purchased`
--
ALTER TABLE `purchased`
  ADD CONSTRAINT `purchased_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `purchased_ibfk_2` FOREIGN KEY (`movieid`) REFERENCES `movies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
