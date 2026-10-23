**1** - criar a tabela de alunos.
CREATE TABLE alunos (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    nome VARCHAR(100) NOT NULL
);

**2** - criar a tabela de emprestimos.
CREATE TABLE emprestimos (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    livro VARCHAR(150) NOT NULL,
    id_aluno INTEGER NOT NULL REFERENCES alunos(id)
);

INSERT INTO alunos (nome) VALUES
('Ana Silva'),
('Bruno Costa'),
('Carla Souza'),
('Diego Lima'),
('Elisa Martins'),
('Felipe Rocha'),
('Gabriela Alves'),
('Heitor Nunes'),
('Isabela Melo'),
('Joao Pedro'),
('Karen Oliveira'),
('Lucas Ferreira'),
('Mariana Santos'),
('Nicolas Ribeiro'),
('Olivia Castro');

INSERT INTO emprestimos (livro, id_aluno) VALUES
('Dom Casmurro', 1),
('O Pequeno Principe', 2),
('A Hora da Estrela', 3),
('Capitaes da Areia', 4),
('Turma da Monica', 5),
('O Hobbit', 6),
('O Alienista', 7),
('A Menina que Roubava Livros', 8),
('Harry Potter e a Pedra Filosofal', 9),
('A Bolsa Amarela', 10);