create table Pedal(

    id auto auto_increment not null,

    tipo varchar(1) not null,

    sub_tipo varchar(99) not null,

    nome varchar(99) not null,

    marca varchar(99) not null,

    ano_producao int(4),

    voltagem decimal(4.1) not null,

    corrente int(5) not null,

    centro_positivo boolean default false,

    stereo boolean default false,

    truebypass boolean default true

)


