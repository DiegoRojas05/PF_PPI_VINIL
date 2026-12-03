-- MySQL dump 10.13  Distrib 8.1.0, for Linux (x86_64)
--
-- Host: localhost    Database: zogo_vinil
-- ------------------------------------------------------
-- Server version	8.1.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `carrito`
--

DROP TABLE IF EXISTS `carrito`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carrito` (
  `id_carrito` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_disco` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_carrito`),
  KEY `id_user` (`id_user`),
  KEY `id_disco` (`id_disco`),
  CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `usuarios` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`id_disco`) REFERENCES `discos` (`id_disco`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carrito`
--

LOCK TABLES `carrito` WRITE;
/*!40000 ALTER TABLE `carrito` DISABLE KEYS */;
/*!40000 ALTER TABLE `carrito` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discos`
--

DROP TABLE IF EXISTS `discos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discos` (
  `id_disco` int NOT NULL AUTO_INCREMENT,
  `nombre_disco` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `portada` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int NOT NULL,
  `artista` varchar(100) NOT NULL,
  `disquera` varchar(100) NOT NULL,
  `anio` year NOT NULL,
  `color` varchar(7) NOT NULL,
  `spotify` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_disco`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discos`
--

LOCK TABLES `discos` WRITE;
/*!40000 ALTER TABLE `discos` DISABLE KEYS */;
INSERT INTO `discos` VALUES (1,'VIDA DE PERROS','Vida de perros es el cuarto álbum de la banda chilena Los Bunkers, lanzado el 8 de septiembre de 2005. Es considerado uno de los discos más exitosos que el grupo chileno ha publicado, siendo editado paralelamente en Estados Unidos y México, que permitirá la internacionalización de la banda. En abril de 2008, la edición chilena de la revista Rolling Stone situó a este álbum en el 26º. lugar dentro de los 50 mejores discos chilenos de todos los tiempos.','vida_de_perros.jpg',2799.00,28,'LOS BUNKERS','NATIONAL RECORDS',2005,'332121','7MGSMfFEHkrbuDNNUUxJ3Z'),(2,'LA VELOCIDAD DE LA LUZ ','La velocidad de la luz es el séptimo álbum de estudio de la banda de rock chilena Los Bunkers. Fue lanzado el 14 de mayo de 2013 en Chile. Este fue su último álbum, antes de que el grupo entrara en receso indefinido desde comienzos de 2014 hasta mediados de 2022.\r\n\r\nEl álbum tiene un estilo más moderno que sus antecesores, ya que fue pensado con un ritmo más bailable, con teclados y sintetizadores, más fresco, pero se mantuvo su estructura de rock clásico.','la_velocidad_de_la_luz.jpg',1599.00,28,'LOS BUNKERS ','SONY MUSIC STRATEGIC MARKETING',2013,'960F0D','7AihR949bXqDLbDfg5EZfG'),(3,'BARRIO ESTACION','Barrio Estación es el nombre del quinto álbum de estudio, de la banda chilena Los Bunkers. Fue lanzado el 19 de junio de 2008 en México, y durante la segunda semana de agosto del mismo año en Chile.\r\n\r\nEl título de la placa proviene del mismísimo Barrio Estación, un característico barrio bohemio de la ciudad de Concepción, ciudad cuna de Los Bunkers en Chile y de varias otras bandas. En un principio, el álbum iba a llamarse Capablanca, como el tema instrumental.','barrio_estacion_1796279289.jpg',1357.00,19,'LOS BUNKERS','UNIVERSAL MUSIC GROUP',2008,'#1e1a01','0htWQyvgHFGwF8S2de8hYj'),(4,'MUSICA DE FONDO MTV','MTV Unplugged/Música de fondo es el segundo álbum en vivo de la banda de rock alternativo Zoé, lanzado el 22 de marzo de 2011 a través de Universal Music Group de México (antes EMI Music México). Fue grabado en versión acústica en sus canciones el 5 de octubre de 2010, como parte de la serie MTV Unplugged. El álbum contiene sus más exitosos sencillos de sus álbumes anteriores y además, contiene una nueva canción llamada «Labios Rotos» (canción inédita de la banda) compuesta y cantada por León Larregui. Tan solo un día después de su lanzamiento, el álbum MTV Unplugged/Música de fondo debutó en el número uno tanto en su edición física y como en la digital, que salieron a la venta simultáneamente en Estados Unidos, España y Latinoamérica.','musica_de_fondo_mtv_1796280596.webp',1868.00,9,'ZOE','EMI',2011,'#424242','5fl6q7SKOuaO2tHXeTaZeV'),(5,'ROCANLOVER','Rocanlover es el segundo álbum de estudio de la banda de rock alternativo Zoé, lanzado el 19 de noviembre de 2003 por Sony Music. Fue producido por el inglés Phil Vinall que hoy en día es principal colaborador de la banda. El álbum tiene el sello de Sony Music México.','rocanlover_1796280836.webp',2157.00,16,'ZOE','SONY MUSIC',2003,'#1f1e1e','45fpjQkEMNvYJn5SGPcCSX'),(6,'ZOE','Zoé es el primer álbum de estudio debut homónimo de la banda de rock alternativo Zoé, lanzado el 23 de octubre del 2001[1] por Sony Music.\r\nAntes del lanzamiento oficial de su álbum debut, Zoé atravesó una etapa formativa durante finales de los años noventa en la que grabó diversas maquetas independientes, entre ellas el conocido Demo Olmos, material publicado en su sitio web que circuló de manera limitada en la escena alternativa de la Ciudad de México. Estas primeras grabaciones ayudaron a consolidar el sonido inicial de la banda y les permitieron obtener presencia en estaciones de radio, foros locales y algunas de sus primeras apariciones en programas de televisión musical en México.','zoe_1796281214.webp',1194.00,9,'ZOE','SONY MUSIC',2001,'#1a3835','505KuEEsIP9oOFrhJC7s5x'),(7,'BOCANADA','Bocanada es el segundo álbum de estudio solista del músico argentino Gustavo Cerati, el primero luego de la disolución del grupo musical Soda Stereo. Fue publicado el 28 de junio de 1999 a través del sello discográfico BMG Ariola, y reeditado como doble LP el 21 de diciembre de 2015 por Sony Music Argentina. Cerati publicó su primer álbum solista Amor amarillo en 1993, en aquel entonces su banda Soda Stereo tenía varios problemas internos que terminaron concluyendo en su disolución y la salida de su último disco Sueño Stereo (1995). Cerati comenzó a trabajar en su segundo disco solista a pesar de que él mismo lo catalogaba como primer disco solista, lo produjo y se caracteriza por sus influencias a la música electrónica.','bocanada_1796281731.webp',3362.00,19,'GUSTAVO CERATI','ARIOLA',1999,'#2b4788','2rIdWbXPjcq8K7BCccBhhC'),(8,'PIANO BAR','Piano Bar es el tercer álbum de estudio en solitario del músico argentino Charly García, editado en 1984. Fue grabado en Estudios ION en la ciudad de Buenos Aires y mezclado en el Electric Lady Studios en la ciudad de Nueva York. La revista Rolling Stone lo colocó n.º 12 en su lista de los mejores discos del rock argentino. La presentación se realizó en el Estadio Luna Park. Las sesiones de grabación quedaron registradas en el DVD Charly García Oro.','piano_bar_1796282264.jpg',2038.00,14,'CHARLY GARCIA','UNIVERSAL MUSIC GROUP',1984,'#000000','17utekM9a95MchXbkbh47k'),(9,'CORAZONES','Corazones es el cuarto álbum de la banda chilena Los Prisioneros, lanzado en 1990. Producido por el argentino Gustavo Santaolalla, en conjunto con Aníbal Kerpel para EMI Odeón Chilena, fue grabado, mezclado y masterizado en Los Ángeles, California. En el extranjero, la distribución del álbum estuvo a cargo de Capitol Records.\r\n\r\nCorazones es esencialmente el primer álbum solista del cantautor Jorge González, quien usó el nombre del grupo a pesar de que Claudio Narea y Miguel Tapia no se involucraron en la grabación del mismo. El álbum es constantemente reseñado como uno de los trabajos más importantes que se han hecho dentro del género del Synth pop en español, sobre todo en lo que concierne a Sudamérica en la década de los 90.','corazones_1796282473.webp',1958.00,30,'LOS PRISIONEROS','EMI',1990,'#1b1e32','1XqzXn8a7Z15Z5tBSouXcH'),(11,'APICULTURA PARA PRINCIPIANTES','Apicultura para principiantes es el album debut de Honey Pot!, una banda de Hermosillo, Sonora, aficionados del genero, las guitarras brillantes, inquietas y golpeadas - cantarle al amor, al dolor, lo juvenil y la pasion por lo humano. Nuestro primer rock yeah.','apicultura_para_principiantes_1796283179.jpg',1000.00,30,'HONEY POT!','HOPELESS RECORDS',2024,'#1c3569','4347ivXcsLTFkPFnL8ZXqP'),(12,'LA FLACA','La flaca es el primer álbum del grupo español Jarabe de Palo que sale a la venta en el año 1996 su sencillo fue \"La flaca\". En 2009 el grupo incluyó una nueva versión de dicha canción para su disco Orquesta reciclando.\r\n\r\n\"La flaca\" se lanzó al mercado el 30 de septiembre de 1996 bajo el sello Virgin Records y supuso la irrupción de Jarabe de Palo en el panorama musical español con un estilo fresco y desenfadado que se convirtió en un gran éxito de ventas, no sólo en España.','la_flaca_1796309701.jpg',1063.00,15,'JARABE DE PALO','VIRGIN RECORD',1996,'#3a6592','6mD9lN6mqu4313KpY1RfIp'),(13,'CUATRO CAMINOS','Cuatro caminos es el quinto álbum de estudio de la banda de rock alternativo Café Tacvba, lanzado al mercado por Universal Music Group de México el 1 de julio de 2003.\r\n\r\nEl nombre del álbum hace referencia a la zona de Cuatro Caminos, en Naucalpan, Estado de México, sitio donde antes existió el Toreo de Cuatro Caminos así como la estación Cuatro Caminos del Metro de la Ciudad de México por la cual se accede a la zona de \"Echegaray\", de donde es originaria la banda y donde ensayaba durante sus primero años; además de ser un juego de palabras aludiendo al hecho de las visiones y formas diferentes en la que los miembros de la agrupación se relacionan con la música.[','cuatro_caminos_1796309977.webp',1730.00,7,'CAFE TACVBA','UNIVERSAL MUSIC GROUP',2003,'#5d4322','3ifA4OUPiT92YB4vYtAdVh'),(14,'ALTA SUCIEDAD','Alta suciedad es el nombre del quinto álbum de estudio grabado por el músico argentino Andrés Calamaro. Fue lanzado al mercado por el sello discográfico WEA International el 9 de septiembre de 1997, fue su primer disco de canciones nuevas, compuestas por el cantautor en su totalidad, tras su separación de la banda Los Rodríguez. El álbum logró vender más de 700 mil copias.\r\n\r\nFue producido por Joe Blaney y grabado con músicos anglosajones en los Estados Unidos. Es el segundo disco más vendido del rock argentino y la revista Rolling Stone lo ubicó en el décimo puesto de su lista de los 100 mejores álbumes del rock argentino.','alta_suciedad_1796310323.jpg',999.00,10,'ANDRES CALAMARO','WEA',1997,'#271e22','55XrKecG9mBBLI3PL3KzXU'),(15,'DONDE JUGARAN LOS NIÑOS?','¿Dónde Jugarán los Niños? es el nombre del tercer álbum de estudio de la banda de rock mexicana Maná, lanzado al mercado el 27 de octubre de 1992, dos años después de su anterior disco Falta amor (1990). Se publicó simultáneamente en más de 40 países. Es para algunos el mejor disco del grupo, ya que incluye éxitos como Oye mi amor, Cachito, Vivir sin aire, Te lloré un río, De pies a cabeza y Como te deseo. Ha vendido 13 millones de copias a nivel mundial.\r\n\r\nEste disco fue el único de la carrera de Maná como quinteto, ya que contó con Iván González en los teclados y César López \"Vampiro\" (ex Azul Violeta, Jaguares) como guitarra, quienes posteriormente abandonaron la banda en 1994.','donde_jugaran_los_ni_os_1796310583.jpg',2199.00,24,'MANA','WEA',1992,'#a22f5f','2G0I22upYkTLYxfoAHiwBK'),(16,'SENDEROS DE TRAICION','Senderos de Traición es el segundo álbum de estudio de la banda española Héroes del Silencio, grabado en los estudios Kirios (Madrid) bajo la producción de Phil Manzanera para Sound & Management (Zúrich).\r\n\r\nFue mezclado en Metropolis Studios (Londres), contando con Keith Bessey como ingeniero de sonido y mezclas.','senderos_de_traicion_1796310830.webp',999.00,15,'HEROES DEL SILENCIO','EMI',1990,'#382f2d','6PsBAHuQ8mzQ0VNrTkXazg'),(17,'SODA ESTEREO','Soda Stereo es el álbum debut de estudio grabado por la banda argentina de rock Soda Stereo, lanzado al mercado por Sony Music Latin (antes CBS) el 27 de agosto de 1984. La producción de este álbum debut estuvo a cargo de Federico Moura, vocalista y líder de Virus.\r\n\r\nEl álbum en sí es único dentro de la carrera de Soda Stereo. Las letras presentan un estilo humorístico e irónico, a tono con el movimiento de la música divertida que había irrumpido en la escena musical argentina a inicios de los \'80 y que tuvo a los propios Soda Stereo como protagonistas junto a Los Twist, Viuda e Hijas de Roque Enroll, Virus y Suéter, entre otros. Por tanto, Soda Stereo es un álbum con un sonido y aire marcadamente distinto al del resto de su discografía, los trabajos posteriores de Soda abandonarían el humor y tendrían un estilo complejo.','soda_estereo_1796311390.webp',999.00,21,'SODA ESTEREO','SONY MUSIC',1984,'#2c5e3b','3i4nU0OIi7gMmXDEhG9ZRt'),(18,'NADA PERSONAL','Nada Personal es el segundo álbum de estudio de la banda argentina de rock Soda Stereo, lanzada en Argentina el 21 de noviembre de 1985 por Sony Music Latin (antes CBS Discos). Fue reeditado en CD por primera vez en 1991.\r\n\r\nDe este álbum, el ranking de las 500 mejores canciones del rock iberoamericano por Al Borde en 2006 premió la canción Cuando Pase el Temblor con el puesto 84°, el de las 20 mejores canciones del rock en español por E! en 2011 con el 12°, el de las 100 mejores canciones del rock argentino por la Rolling Stone Argentina y MTV en 2002 con el 68°, y el de las 100 mejores canciones del rock argentino por Rock.com.ar en 2007 premió la canción Nada personal con el 74°.','nada_personal_1796311719.webp',1299.00,6,'SODA ESTEREO','SONY MUSIC',1985,'#2e1754','0hyq754QnaKHYpH32QnWqs'),(19,'CANCION ANIMAL','Canción Animal es el quinto álbum de estudio de la banda argentina de rock Soda Stereo, publicado el 7 de agosto de 1990 por Sony Music Latin (antes CBS). El álbum fue grabado en los Criteria Recording Studios de la ciudad de Miami, Florida, entre los meses de junio y julio de 1990, bajo la producción de los músicos Gustavo Cerati y Zeta Bosio.\r\n\r\nCanción animal es ampliamente reconocido como el mejor álbum de Soda Stereo a lo largo de su carrera, dejando huella no solo en la escena del rock argentino, sino en todo el rock latino en general. Es considerado uno de los álbumes más importantes y emblemáticos en la historia del rock en español, ocupando constantemente lugares destacados en numerosas listas de los mejores álbumes del rock en español de todos los tiempos.','cancion_animal_1796311981.webp',1380.00,4,'SODA ESTEREO','SONY MUSIC',1990,'#993105','3GoSlKTNcVOp1ZxE5OOXeN'),(20,'CON TODO RESPETO','Con Todo Respeto es el cuarto álbum de estudio de la banda mexicana Molotov, publicado en 2004. El disco fue producido por la propia banda y está compuesto principalmente por versiones de canciones de distintos artistas y géneros musicales, reinterpretadas con el característico estilo de Molotov.\r\n\r\nEl álbum destaca por su combinación de rock, rap, funk y humor irreverente, dando un giro particular a temas conocidos mediante letras provocadoras, sátira y una actitud desenfadada. A diferencia de sus trabajos anteriores, este disco apuesta por rendir homenaje a otros músicos desde una perspectiva burlona y transgresora, manteniendo la identidad contestataria que caracteriza a la banda.','con_todo_respeto_1796312523.jpg',999.00,10,'MOLOTOV','UNIVERSAL MUSIC GROUP',2024,'#4f4f4f','4ADDkSjbJOifFZrwKke5GH'),(21,'LO QUE ANDAMOS BUSCANDO','Lo que andábamos buscando es el segundo álbum de la banda de rock mexicana Elefante. Fue el segundo y último trabajo grabado con Reyli Barba, antes de su salida en 2003.\r\n\r\nLas canciones más destacadas de este trabajo fueron \"El Abandonao\", \"La Condena\" y \"Sabor a Chocolate\". Esta última formó parte de la banda sonora de la película Amar te duele, protagonizada por Luis Fernando Peña y Martha Higareda.','lo_que_andamos_buscando_1796318853.jpg',899.00,14,'ELEFANTE','SONY MUSIC',2002,'#a3221c','5v3tEjfsPvLN3aDawSSx7h'),(22,'FLAMINGOS','Flamingos es el tercer álbum de estudio del músico español Enrique Bunbury.\r\n\r\nEl disco fue preproducido entre junio y septiembre del año 2001 en Molinos (Teruel) y grabado en Aviñonet, provincia de Gerona, en los estudios Music Lan entre noviembre de 2001 y febrero de 2002. Es el álbum más exitoso de su carrera, llegando a vender al poco tiempo más de 300 000 copias.','flamingos_1796319804.webp',999.00,21,'BUNBURY','EMI',2002,'#1c1e35','2MUTc0OJT6lOZCwifS1LyB'),(23,'DALTONICO','Daltónico es el tercer álbum de estudio de la banda mexicana Enjambre. Se lanzó en el 28 de septiembre de 2010. Fue escrito en su mayoría por el vocalista Luis Humberto Navejas, aunque también cuenta con las participaciones de Julián y Rafael Navejas en La duda y Makin\' it back —esta última es una canción escrita en inglés—. Se compone de trece canciones originales, del cual se extrajeron sencillos como Visita y Dulce soledad. Se distribuyó por Universal Music México.\r\n\r\nCon Daltónico la Asociación Mexicana de Productores de Fonogramas y Videogramas (AMPROFON) les otorgó doble disco de oro y platino por más de 240 000 copias vendidas','daltonico_1796320263.jpg',2300.00,10,'ENJAMBRE','EMI',2010,'#7e1811','5oWrwOXe12fNZc4r13XODy'),(24,'CLUB DE ORO','Club de Oro es el segundo álbum de estudio de la banda mexicana Los Vaguens, originaria de Acapulco, Guerrero, publicado el 6 de junio de 2025. El disco está compuesto por 17 canciones y presenta una propuesta musical que combina pop rock, balada rock y sonidos retro. \r\n\r\nEl álbum destaca por su atmósfera nostálgica y romántica, con influencias tropicales y psicodélicas que evocan la esencia costera de su lugar de origen. A través de melodías envolventes y letras que exploran el amor, el deseo, la nostalgia y las relaciones personales, Club de Oro consolida la identidad musical de la banda dentro de la escena independiente mexicana.','club_de_oro_1796321191.jpg',899.00,30,'LOS VAGUENS','Symphonic Distribution',2025,'#567294','0x56Jweg1a0cModILr2dh9'),(25,'CAIFANES','Caifanes es el álbum debut homónimo de la banda mexicana Caifanes, publicado en 1988. El disco representa una de las propuestas más importantes del rock mexicano de finales de los años ochenta, combinando influencias del rock gótico, post-punk y new wave con elementos de la música popular mexicana.\r\n\r\nEl álbum destaca por su atmósfera oscura y melancólica, sus guitarras envolventes, sintetizadores y letras cargadas de simbolismo, romanticismo y misticismo. Canciones como «Viento», «Mátenme Porque Me Muero» y «Amanece» contribuyeron a consolidar la identidad de la banda y a posicionar el disco como una obra fundamental en la historia del rock mexicano.','caifanes_1796322707.webp',2300.00,15,'CAIFANES','ARIOLA',1988,'#6e0c20','7oNSmwtmqu8EvnD3cv2HOr'),(26,'EL DIABLITO','El Diablito (Volumen II) es el segundo álbum de estudio de la banda mexicana Caifanes, publicado el 19 de junio de 1990 por RCA Records. El disco fue grabado en los estudios Electric Lady de Nueva York durante octubre y noviembre de 1989, con la producción de Oscar López y Daniel Freiberg.\r\n\r\n\r\nEl álbum representa una evolución en el sonido de Caifanes, incorporando una identidad más arraigada en la cultura mexicana mediante referencias populares, elementos musicales tradicionales y una combinación de rock alternativo y post-punk. Destaca por sus atmósferas melancólicas, letras poéticas y cargadas de simbolismo, abordando temas como el amor, la muerte, la memoria y las inquietudes sociales. Canciones como «La célula que explota», «Antes de que nos olviden» y «Los dioses ocultos» lo consolidaron como uno de los discos más representativos e importantes del rock mexicano.','el_diablito_1796322941.jpg',2300.00,10,'CAIFANES','ARIOLA',1991,'#86415a','2cGrlR3OJwtQXUa4aQJRCV'),(27,'EL SILENCIO','El Silencio es el tercer álbum de estudio de la banda mexicana Caifanes, publicado el 29 de mayo de 1992 por RCA Records. El disco fue grabado en los estudios Royal Recorders, en Lake Geneva, Wisconsin, Estados Unidos, bajo la producción del músico estadounidense Adrian Belew. \r\n\r\nEl álbum representa la consolidación de la identidad musical de Caifanes, combinando rock alternativo con elementos de la música tradicional mexicana y latinoamericana. Destaca por su riqueza instrumental, sus atmósferas envolventes y sus letras cargadas de simbolismo, melancolía y crítica social. Canciones como «No dejes que...», «Nubes», «Nos vamos juntos» y «Miércoles de ceniza» lo convirtieron en uno de los discos más emblemáticos e influyentes de la historia del rock mexicano.','el_silencio_1796323143.webp',2300.00,15,'CAIFANES','ARIOLA',1992,'#a6261e','1WrK98KVZxkTgMD3a9Kpnl'),(28,'ALMA EN FUEGO','Alma en Fuego es el segundo álbum de estudio de la banda mexicana de ska Inspector, originaria de Monterrey, Nuevo León, publicado originalmente en 2001 de manera independiente y relanzado en 2002 bajo el sello Universal Music. El disco está compuesto por 13 canciones y representa el trabajo que consolidó a la agrupación dentro de la escena del ska mexicano.\r\n\r\nEl álbum destaca por su combinación de ska, reggae y elementos del rock y la música romántica, dando forma a un estilo que la propia banda ha denominado ska romántico. Sus letras abordan principalmente el amor, el desamor, la nostalgia y las relaciones personales, alternando melodías bailables con una marcada carga sentimental. Canciones como «Amargo Adiós», «Amnesia» y «Cara de Chango» lo convirtieron en uno de los discos más representativos e importantes de la historia del ska mexicano.','alma_en_fuego_1796323370.jpg',999.00,10,'INSPECTOR','UNIVERSAL MUSIC GROUP',2002,'#6b1612','6xwImhyXk9H1xYsccwKPIk'),(29,'LANZA INTERNACIONAL','Lanza Internacional es el álbum debut homónimo de la banda chileno-mexicana Lanza Internacional, publicado el 10 de noviembre de 2017. El grupo está integrado por los hermanos Francisco y Mauricio Durán, exintegrantes de Los Bunkers, junto al baterista mexicano Ricardo Nájera. El disco está compuesto por diez canciones y representa el inicio de una nueva etapa musical para sus integrantes.\r\n\r\nEl álbum destaca por su combinación de indie rock, rock alternativo, new wave y post-punk, con una marcada influencia de los sonidos electrónicos de los años ochenta. Sus canciones presentan una propuesta energética y moderna, acompañada de letras que reflexionan sobre la realidad social y política, las relaciones humanas y la influencia de la tecnología en la vida cotidiana. Temas como «Mala Fama», «Corredor» y «Tomar el Sol» representan la identidad sonora de este proyecto, que busca explorar nuevos territorios dentro del rock latinoamericano.','lanza_internacional_1796323695.jpg',999.00,10,'LANZA INTERNACIONAL','EVOLUCION DISCOS',2017,'#883053','1oNyerdR6z6pdQHFbYffrf'),(30,'FUERZA NATURAL','Fuerza Natural es el quinto y último álbum de estudio como solista del músico argentino Gustavo Cerati, publicado el 1 de septiembre de 2009 bajo el sello Sony Music. El disco está compuesto por 13 canciones y fue coproducido por el propio Cerati junto al productor venezolano Héctor Castillo. La grabación se realizó principalmente en los estudios Unísono de Buenos Aires, con sesiones adicionales en Nueva York. \r\n\r\nEl álbum representa una exploración de nuevos sonidos dentro de la carrera solista de Cerati, alejándose de las guitarras eléctricas predominantes en su anterior trabajo, Ahí Vamos, para acercarse al folk, el pop rock, la psicodelia y los sonidos acústicos. Destaca por su atmósfera introspectiva y envolvente, con letras que evocan viajes, naturaleza, espiritualidad y transformación personal. Canciones como «Déjà vu», «Magia», «Cactus» y «Rapto» reflejan la riqueza sonora de un disco que se convirtió en el último trabajo de estudio publicado en vida por el músico.','fuerza_natural_1796323843.webp',1299.00,16,'GUSTAVO CERATI','ARIOLA',2009,'#000000','51wepZm3YvZfvFxiu7D5F8'),(31,'INFAME','Infame es el séptimo álbum de estudio de la banda argentina Babasónicos, publicado el 19 de octubre de 2003 bajo el sello PopArt Discos. El disco fue producido por Andrew Weiss en colaboración con la propia banda y está compuesto por 14 canciones. Este trabajo representa una etapa importante en la trayectoria del grupo, consolidando el éxito comercial y la proyección internacional que habían comenzado a alcanzar con su anterior álbum, Jessico.\r\n\r\nEl álbum destaca por su combinación de rock alternativo, pop rock, glam, electrónica y elementos de la música romántica, incorporando melodías más accesibles sin abandonar el estilo experimental e irreverente de la banda. Sus letras exploran el deseo, las relaciones personales, la seducción y las contradicciones humanas, con una marcada actitud provocadora. Canciones como «Irresponsables», «P*tita», «Risa» y «¿Y qué?» se convirtieron en algunos de los temas más reconocidos de Babasónicos, haciendo de Infame uno de los discos más representativos del rock argentino de los años dos mil.','infame_1796324037.jpg',1295.00,15,'BABASONICOS','EMI',2003,'#2c333a','7FYLw9fTOiYnJFbFk2Mntn');
/*!40000 ALTER TABLE `discos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historial`
--

DROP TABLE IF EXISTS `historial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `historial` (
  `id_compra` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_disco` int NOT NULL,
  `cantidad` int NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_compra`),
  KEY `id_user` (`id_user`),
  KEY `id_disco` (`id_disco`),
  CONSTRAINT `historial_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `usuarios` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `historial_ibfk_2` FOREIGN KEY (`id_disco`) REFERENCES `discos` (`id_disco`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historial`
--

LOCK TABLES `historial` WRITE;
/*!40000 ALTER TABLE `historial` DISABLE KEYS */;
INSERT INTO `historial` VALUES (1,1,1,2,'2026-12-03 04:49:14'),(2,2,3,1,'2026-12-03 06:34:28'),(3,2,2,2,'2026-12-03 06:34:28'),(4,2,6,1,'2026-12-03 17:07:11'),(5,2,18,1,'2026-12-03 17:07:11'),(6,4,4,1,'2026-12-03 18:59:47'),(7,4,19,2,'2026-12-03 18:59:47');
/*!40000 ALTER TABLE `historial` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nombre_user` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `numero_tarjeta` varchar(20) NOT NULL,
  `direccion_postal` text NOT NULL,
  `rol` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'cliente',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Diego Rojas Lara','diego.rojas05@anahuac.mx','$2y$12$1ukcKWNNYVMlb2W19Nt5G.xkucNX3CCt49/D6AZGktB0eNnOqRKJq','2005-01-19','7530125876433394','02176','admin'),(2,'Pedro Navaja','pedro_navaj4@gmail.com','$2y$12$6Sja4PDmp3yT4fZ3OkvM9.WJZO5j0RIf6ep9HddIFUhpcxT/w5d/S','1968-09-18','7410852096303570','Coyoacan 32b','cliente'),(3,'Emilio Cruz','e.cruz@anahuac.mx','$2y$12$UHSueQMEtBRdLwYEts.TK.1Ckmg.upCJv9oMILIsPPfqvYqnPB8Z2','2003-12-18','7896541230218465','Calle siempreviva','cliente'),(4,'Emilio Cruz Matienzo','emilio.cruz18@anahuac.mx','$2y$12$5hhzvsLTRhozpxh.GYqzEurl4UIXTR0k122G1v62jO0X2dwCkjo0m','2003-12-18','10293847561029','05100','cliente');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 19:08:09
