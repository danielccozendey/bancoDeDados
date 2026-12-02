Mostrar os dados das tabelas
SELECT * FROM alunos;
SELECT * FROM emprestimos;
2 INNER JOIN
SELECT alunos.nome, emprestimos.livro 
FROM alunos 
INNER JOIN emprestimos ON alunos.id = emprestimos.id_aluno;
Os alunos Larissa, Marcos, Natália, Pedro e Sofia não apareceram porque não pegaram livros.

LEFT JOIN
SELECT alunos.nome, emprestimos.livro 
FROM alunos 
LEFT JOIN emprestimos ON alunos.id = emprestimos.id_aluno;
Apareceu NULL no lugar do livro dos alunos que não pegaram nenhum.

Alunos que nunca pegaram livros
SELECT alunos.nome 
FROM alunos 
LEFT JOIN emprestimos ON alunos.id = emprestimos.id_aluno 
WHERE emprestimos.id IS NULL;
Larissa, Marcos, Natália, Pedro e Sofia.

Empréstimo para o aluno 50
INSERT INTO emprestimos (id, livro, id_aluno) 
VALUES (11, 'Turma da Mônica', 50);