
create database bdFibra;
use bdFibra;
create table Planes
(
	IdPlanes int primary key auto_increment,
    Megas int not null,
    Precio decimal(5,2) not null,
    Descripcion varchar(100)
);
insert into planes values(default, 20, 50, "20 MEGAS DE DESCARGA Y 20 DE SUBIDA");
insert into planes values(default, 30, 80, "30 MEGAS DE DESCARGA Y 30 DE SUBIDA");
insert into planes values(default, 50, 100, "50 MEGAS DE DESCARGA Y 50 DE SUBIDA");
insert into planes values(default, 80, 130, "80 MEGAS DE DESCARGA Y 80 DE SUBIDA");

create table Tipodocumento
(
    IdDocumento int primary key auto_increment,
    Documento varchar(50)
);
insert into tipodocumento values(default,"DNI");
insert into tipodocumento values(default,"Carnet EXT.");
insert into tipodocumento values(default,"RUC");
insert into tipodocumento values(default,"Pasaporte");


create table ZonaCobertura(
	IdZona int primary key auto_increment,
	NombreZona varchar(100) not null
);
select *from ZonaCobertura;
insert into ZonaCobertura values(default, 'Libertad');

create table Persona
(
	IdPersona int primary key auto_increment,
    Nombre varchar(50) not null,
    Apellido varchar(50) not null,
    IdDocumento int not null,
    NumIdent char(15)  not null,
	Direccion varchar(100) not null,
	NumContacto char(15) not null,
    Correo varchar(100) not null,
    EstadoP int not null,
    IdZona int null,
    foreign key (IdZona) references ZonaCobertura(IdZona),
	foreign key (IdDocumento) references tipodocumento(IdDocumento)
);
SELECT * FROM PERSONA;
-- CREADO USUARIO
insert into Persona values(default, 'Manuel', 'Fernandez', 1, 75123489, 'Av. San Sebastian', 967854358, 'Manuel@gmail.com', 1, null);
insert into Persona values(default, 'Esperanza', 'Hernandez', 1, 75653489, 'Av. San Juan', 968234358, 'Esperancita@gmail.com', 1, null);

-- ESTADOS !
create table EstadoPer(
IdEstadoPer int auto_increment primary key,
DescripcionPer varchar(50)
);
insert into EstadoPer values(null, 'Pedido en Espera');
insert into EstadoPer values(null, 'Instalacion Finalizada');

create table EstadoIns(
IdEstadoIns int auto_increment primary key,
DescripcionIns varchar(50)
);

insert into EstadoIns values(null, 'Espera');
insert into EstadoIns values(null, 'Proceso');
insert into EstadoIns values(null, 'Finalizado');
--

create table Cargo
(
	IdCargo int primary key auto_increment,
	Descripcion varchar(50) not null 
);

insert into Cargo values(default, "Secretaria"),
(default, "Tecnico");


create table Usuario
(
	IdUsuario int primary key auto_increment,
	Usuario varchar(100) not null,
	Contrasena varchar(100) not null,
	IdCargo int not null,	
    IdPersona int not null,	
    EstadoU int not null,
    foreign key (IdCargo) references Cargo(IdCargo),
    foreign key (IdPersona) references Persona(IdPersona)
); 

select * from Persona;
insert into Usuario values(default, 'ManuelT', '123456', 2, 1, 1);
insert into Usuario values(default, 'prueba', 'prueba123456', 1, 2, 1);
SELECT * FROM USUARIO;
create table Pedido
(
	IdPedido int primary key auto_increment,
    IdPlanes int not null,
    IdPersona int not null,
    IdEstadoPer int not null,
    IdEstadoIns int not null,
    FechaHora datetime not null,
    foreign key (IdPlanes) references Planes(IdPlanes),
    foreign key (IdPersona) references Persona(IdPersona),
    foreign key (IdEstadoPer) references EstadoPer(IdEstadoPer),
    foreign key (IdEstadoIns) references EstadoIns(IdEstadoIns)
);
create table ficha_tecnica
(
	IdFicha int primary key auto_increment,
    IdPedido int not null,
    IdUsuario int not null,
    FechaHora datetime not null,
    Materiales varchar(100) not null,
    foreign key (IdPedido) references Pedido(IdPedido),
    foreign key (IdUsuario) references Usuario(IdUsuario)
); 
select * from Pedido;
select * from Persona;
select * from Pedido;

SELECT *FROM ficha_tecnica;