INSERT INTO users (username, email, password)
VALUES (
    'admin',
    'admin@example.com',
    '$2y$10$ExOVedlAKWQMl7eQwuAaIuQifvwW.RR2i4s7xBPPGHZ4vNvaJqGv6'
);

INSERT INTO portfolio_projects (title, description, image) VALUES
('Project One', 'A sample portfolio project description.', ''),
('Project Two', 'Another sample project with modern UI.', ''),
('Project Three', 'Secure backend and responsive frontend.', '');
