/*==============================================================*/
/* Nom de SGBD :  PostgreSQL 9.x                                */
/* Date de création :  14/12/2026 14:44:08                      */
/*==============================================================*/


drop index CATEGORIE_PK;

drop table CATEGORIE;

drop index ETRE_DE_GARDE_FK;

drop index GARDE_PK;

drop table GARDE;

drop index APPARTENIR_FK;

drop index MEDICAMENT_PK;

drop table MEDICAMENT;

drop index POSSEDER_FK;

drop index PHARMACIE_PK;

drop table PHARMACIE;

drop index STOCKER_FK;

drop index STOCKER2_FK;

drop index STOCKER_PK;

drop table STOCKER;

drop index TRAVAILLER_FK;

drop index UTILISATEUR_PK;

drop table UTILISATEUR;

/*==============================================================*/
/* Table : CATEGORIE                                            */
/*==============================================================*/
create table CATEGORIE (
   IDCATEGORIE          INT4                 not null,
   LIBELLE              VARCHAR(50)          null,
   constraint PK_CATEGORIE primary key (IDCATEGORIE)
);

/*==============================================================*/
/* Index : CATEGORIE_PK                                         */
/*==============================================================*/
create unique index CATEGORIE_PK on CATEGORIE (
IDCATEGORIE
);

/*==============================================================*/
/* Table : GARDE                                                */
/*==============================================================*/
create table GARDE (
   IDGARDE              INT4                 not null,
   IDPHARMACIE          INT4                 not null,
   DATEDEBUT            DATE                 null,
   DATEFIN              DATE                 null,
   constraint PK_GARDE primary key (IDGARDE)
);

/*==============================================================*/
/* Index : GARDE_PK                                             */
/*==============================================================*/
create unique index GARDE_PK on GARDE (
IDGARDE
);

/*==============================================================*/
/* Index : ETRE_DE_GARDE_FK                                     */
/*==============================================================*/
create  index ETRE_DE_GARDE_FK on GARDE (
IDPHARMACIE
);

/*==============================================================*/
/* Table : MEDICAMENT                                           */
/*==============================================================*/
create table MEDICAMENT (
   IDMEDICAMENT         INT4                 not null,
   IDCATEGORIE          INT4                 not null,
   LIBELLE              VARCHAR(50)          null,
   PRIX                 DECIMAL(10,2)        null,
   constraint PK_MEDICAMENT primary key (IDMEDICAMENT)
);

/*==============================================================*/
/* Index : MEDICAMENT_PK                                        */
/*==============================================================*/
create unique index MEDICAMENT_PK on MEDICAMENT (
IDMEDICAMENT
);

/*==============================================================*/
/* Index : APPARTENIR_FK                                        */
/*==============================================================*/
create  index APPARTENIR_FK on MEDICAMENT (
IDCATEGORIE
);

/*==============================================================*/
/* Table : PHARMACIE                                            */
/*==============================================================*/
create table PHARMACIE (
   IDPHARMACIE          INT4                 not null,
   IDUTILISATEUR        INT4                 not null,
   NOM                  VARCHAR(50)          null,
   ADRESSE              VARCHAR(100)         null,
   TELEPHONE            VARCHAR(20)          null,
   constraint PK_PHARMACIE primary key (IDPHARMACIE)
);

/*==============================================================*/
/* Index : PHARMACIE_PK                                         */
/*==============================================================*/
create unique index PHARMACIE_PK on PHARMACIE (
IDPHARMACIE
);

/*==============================================================*/
/* Index : POSSEDER_FK                                          */
/*==============================================================*/
create  index POSSEDER_FK on PHARMACIE (
IDUTILISATEUR
);

/*==============================================================*/
/* Table : STOCKER                                              */
/*==============================================================*/
create table STOCKER (
   IDPHARMACIE          INT4                 not null,
   IDMEDICAMENT         INT4                 not null,
   QUANTITE             INT4                 null,
   constraint PK_STOCKER primary key (IDPHARMACIE, IDMEDICAMENT)
);

/*==============================================================*/
/* Index : STOCKER_PK                                           */
/*==============================================================*/
create unique index STOCKER_PK on STOCKER (
IDPHARMACIE,
IDMEDICAMENT
);

/*==============================================================*/
/* Index : STOCKER2_FK                                          */
/*==============================================================*/
create  index STOCKER2_FK on STOCKER (
IDPHARMACIE
);

/*==============================================================*/
/* Index : STOCKER_FK                                           */
/*==============================================================*/
create  index STOCKER_FK on STOCKER (
IDMEDICAMENT
);

/*==============================================================*/
/* Table : UTILISATEUR                                          */
/*==============================================================*/
create table UTILISATEUR (
   IDUTILISATEUR        INT4                 not null,
   IDPHARMACIE          INT4                 null,
   NOM                  VARCHAR(50)          null,
   PRENOM               VARCHAR(50)          null,
   LOGIN                VARCHAR(50)          null,
   MOTDEPASSE           VARCHAR(255)         null,
   ROLE                 VARCHAR(20)          null,
   constraint PK_UTILISATEUR primary key (IDUTILISATEUR)
);

/*==============================================================*/
/* Index : UTILISATEUR_PK                                       */
/*==============================================================*/
create unique index UTILISATEUR_PK on UTILISATEUR (
IDUTILISATEUR
);

/*==============================================================*/
/* Index : TRAVAILLER_FK                                        */
/*==============================================================*/
create  index TRAVAILLER_FK on UTILISATEUR (
IDPHARMACIE
);

alter table GARDE
   add constraint FK_GARDE_ETRE_DE_G_PHARMACI foreign key (IDPHARMACIE)
      references PHARMACIE (IDPHARMACIE)
      on delete restrict on update restrict;

alter table MEDICAMENT
   add constraint FK_MEDICAME_APPARTENI_CATEGORI foreign key (IDCATEGORIE)
      references CATEGORIE (IDCATEGORIE)
      on delete restrict on update restrict;

alter table PHARMACIE
   add constraint FK_PHARMACI_POSSEDER_UTILISAT foreign key (IDUTILISATEUR)
      references UTILISATEUR (IDUTILISATEUR)
      on delete restrict on update restrict;

alter table STOCKER
   add constraint FK_STOCKER_STOCKER_MEDICAME foreign key (IDMEDICAMENT)
      references MEDICAMENT (IDMEDICAMENT)
      on delete restrict on update restrict;

alter table STOCKER
   add constraint FK_STOCKER_STOCKER2_PHARMACI foreign key (IDPHARMACIE)
      references PHARMACIE (IDPHARMACIE)
      on delete restrict on update restrict;

alter table UTILISATEUR
   add constraint FK_UTILISAT_TRAVAILLE_PHARMACI foreign key (IDPHARMACIE)
      references PHARMACIE (IDPHARMACIE)
      on delete restrict on update restrict;

