CREATE TYPE article_status AS ENUM ('draft', 'published');

CREATE TABLE users (
	id SERIAL PRIMARY KEY,
	username VARCHAR(50) NOT NULL UNIQUE,
	password VARCHAR(255) NOT NULL,
	email VARCHAR(100),
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
	id SERIAL PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	slug VARCHAR(100) NOT NULL UNIQUE,
	description TEXT,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
	id SERIAL PRIMARY KEY,
	title VARCHAR(255) NOT NULL,
	slug VARCHAR(255) NOT NULL UNIQUE,
	excerpt TEXT,
	content TEXT NOT NULL,
	image VARCHAR(255),
	image_alt VARCHAR(255),
	meta_title VARCHAR(70),
	meta_description VARCHAR(160),
	category_id INT NOT NULL REFERENCES categories(id) ON DELETE RESTRICT,
	author_id INT REFERENCES users(id) ON DELETE SET NULL,
	status article_status DEFAULT 'draft',
	views INT DEFAULT 0,
	published_at TIMESTAMP NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_articles_slug ON articles(slug);
CREATE INDEX idx_articles_status ON articles(status);
CREATE INDEX idx_articles_published_at ON articles(published_at);

-- Index composite pour les listes publiques : WHERE status='published' + ORDER BY published_at DESC
CREATE INDEX IF NOT EXISTS idx_articles_status_published_at_desc
	ON articles(status, published_at DESC);

-- Index composite pour les pages categories et le comptage par categorie
CREATE INDEX IF NOT EXISTS idx_articles_category_status_published_at_desc
	ON articles(category_id, status, published_at DESC);

-- Index pour la liste admin triee par date de creation
CREATE INDEX IF NOT EXISTS idx_articles_created_at_desc
	ON articles(created_at DESC);

CREATE TABLE media (
	id SERIAL PRIMARY KEY,
	filename VARCHAR(255) NOT NULL,
	original_name VARCHAR(255) NOT NULL,
	alt_text VARCHAR(255),
	mime_type VARCHAR(50),
	size INT,
	uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
	NEW.updated_at = CURRENT_TIMESTAMP;
	RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_users_updated_at BEFORE UPDATE ON users
	FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_articles_updated_at BEFORE UPDATE ON articles
	FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

INSERT INTO users (username, password, email) VALUES
('admin', '$2y$10$Zze3OmcjMgqlzpBi9EuULeTOw0Bc9BIwSdiajnSUwxapjEUOX/zBO', 'admin@example.com');

INSERT INTO categories (name, slug, description) VALUES
('Actualites', 'actualites', 'Les dernieres nouvelles du conflit'),
('Analyses', 'analyses', 'Analyses geopolitiques et strategiques'),
('Histoire', 'histoire', 'Contexte historique du conflit'),
('Temoignages', 'temoignages', 'Temoignages et recits');

INSERT INTO articles (title, slug, excerpt, content, image, image_alt, meta_title, meta_description, category_id, author_id, status, published_at) VALUES
(
	'Comprendre le conflit en Iran : les origines',
	'comprendre-conflit-iran-origines',
	'Une analyse approfondie des causes historiques et geopolitiques du conflit en Iran.',
	'<p>Le conflit en Iran trouve ses racines dans une combinaison complexe de facteurs historiques, religieux et geopolitiques.</p><h2>Contexte historique</h2><p>Pour comprendre la situation actuelle, il est essentiel de remonter aux evenements cles qui ont faconne la region...</p><h2>Les acteurs principaux</h2><p>Plusieurs puissances regionales et internationales sont impliquees dans ce conflit...</p>',
	'origine_du_conflit.webp',
	'Batiment endommage apres des frappes, illustration des origines du conflit',
	'Comprendre le conflit en Iran : origines et causes',
	'Decouvrez les origines historiques et geopolitiques du conflit en Iran. Analyse complete des causes et des acteurs impliques.',
	3,
	1,
	'published',
	NOW()
),
(
	'Les consequences humanitaires de la guerre',
	'consequences-humanitaires-guerre-iran',
	'Un regard sur l''impact humain du conflit et la crise humanitaire qui en decoule.',
	'<p>La guerre en Iran a des consequences devastatrices sur la population civile.</p><h2>Deplacements de population</h2><p>Des millions de personnes ont ete contraintes de fuir leurs foyers...</p><h2>Acces aux soins</h2><p>Le systeme de sante est fortement impacte par le conflit...</p>',
	'2121427.webp',
	'Procession et solidarite, impact humain du conflit',
	'Consequences humanitaires de la guerre en Iran',
	'Analyse de l''impact humanitaire du conflit en Iran : deplacements, acces aux soins, et aide internationale.',
	1,
	1,
	'published',
	NOW()
),
(
	'Position de la communaute internationale',
	'position-communaute-internationale-iran',
	'Comment reagissent les grandes puissances face au conflit iranien ?',
	'<p>La communaute internationale est divisee sur la marche a suivre concernant le conflit en Iran.</p><h2>Les positions occidentales</h2><p>Les pays occidentaux adoptent des approches variees...</p><h2>Le role de l''ONU</h2><p>Les Nations Unies tentent de faciliter un dialogue...</p>',
	'position.webp',
	'Rencontre diplomatique entre dirigeants, enjeux internationaux',
	'Reactions internationales au conflit en Iran',
	'Decouvrez les positions des grandes puissances et le role de l''ONU face au conflit en Iran.',
	2,
	1,
	'published',
	NOW()
);
