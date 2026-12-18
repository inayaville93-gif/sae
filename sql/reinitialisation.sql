CREATE TABLE Reinitialisation(
   id_reinit SERIAL PRIMARY KEY,
   id_user INT NOT NULL REFERENCES Utilisateur(id_user),
   token_hash VARCHAR(64) NOT NULL UNIQUE,
   expiration TIMESTAMP NOT NULL,
   utilise BOOLEAN NOT NULL DEFAULT FALSE
);