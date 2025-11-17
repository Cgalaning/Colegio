CREATE DATABASE colegio

USE colegio;

CREATE Table estudiantes(
    codigo INT AUTO_INCREMENT,
    nombre VARCHAR(50),
    identificacion VARCHAR(20),
    telefono VARCHAR(20),
    direccion VARCHAR(500),
    email VARCHAR(100),
    curso VARCHAR(20),
    PRIMARY KEY (codigo)
);
DROP TABLE estudiantes

CREATE Table profesores(
    codigo INT AUTO_INCREMENT,
    nombre VARCHAR(50),
    identificacion VARCHAR(20),
    telefono VARCHAR(20),
    direccion VARCHAR(500),
    email VARCHAR(100),
    curso VARCHAR(20),
    PRIMARY KEY (codigo)
);

DROP TABLE profesores

CREATE Table notas(
    nombre VARCHAR(30),
    codigo INT(10),
    nota VARCHAR(15)
);

DROP TABLE notas

CREATE Table clase(
    alumno VARCHAR(20),
    mail VARCHAR(30),
    codigocurso VARCHAR(10)
);

DROP TABLE clase

CREATE Table caja(
    fecha DATE,
    nombre VARCHAR(20),
    identificador VARCHAR (10),
    direccion VARCHAR(200),
    curso VARCHAR(20),
    cuota INT(10),
    costo INT(50),
    descripcion VARCHAR(500)
);

DROP TABLE caja

CREATE Table tarjeta(
    fecha DATE,
    importe INT(50),
    numtarjeta VARCHAR(30)
    
);

DROP TABLE tarjeta

