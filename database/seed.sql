USE preverix;
INSERT INTO organizacion VALUES (1,'Minera Las Bambas S.A.','Las Bambas','lasbambas.com');
INSERT INTO alias_organizacion (organizacion_id,idioma,alias) VALUES (1,'es','Las Bambas'),(1,'en','Las Bambas');
INSERT INTO expediente VALUES (1,1,'Perú','Rejillas, plataformas y tuberías de plástico reforzado con fibra de vidrio (FRP / PRFV)','R00 y R01','Identificar un cargo o canal pertinente y conseguir la primera solicitud de cotización oficial','estándar','desde cero','PDF');
INSERT INTO fuente (id,codigo,titulo,enlace_documento,autor,seccion,fecha_consulta,fecha_dato,simulada) VALUES
(1,'OF-01','Nuestra operación','https://www.lasbambas.com/seccion-acerca-de-las-bambas-nuestra-operacion','Las Bambas','Nuestra operación','2026-12-06',NULL,0),
(2,'OF-02','Proveedores','https://www.lasbambas.com/proveedores','Las Bambas','Proveedores','2026-12-06',NULL,0),
(3,'OF-03','Transporte de bienes para ejecución de Orden de Servicio','https://www.lasbambas.com/userfiles/cms/pagina/documento/las-bambas-transporte-de-bienes-en-orden-de-servicio.pdf','Minera Las Bambas S.A.','Página 1','2026-12-06',NULL,0),
(4,'DEMO-F01','Fuente ficticia de funciones','', 'Entidad ficticia','Ejemplo','2026-12-06',NULL,1),
(5,'DEMO-F02','Fuente ficticia de organización','', 'Entidad ficticia','Ejemplo','2026-12-06',NULL,1),
(6,'DEMO-F03','Fuente ficticia de seguimiento','', 'Entidad ficticia','Ejemplo','2026-12-06',NULL,1);
INSERT INTO cargo (id,codigo,titulo_original,idioma,traduccion,familia,nivel,simulada) VALUES
(1,'DEMO-C01','Gerente de cadena de suministro ficticio','es',NULL,'Cadena de suministro','Gerencia',1),
(2,'DEMO-C02','Supply Chain Head (Demo)','en','Jefe de cadena de suministro ficticio','Cadena de suministro','Jefatura',1),
(3,'DEMO-C03','Analista de abastecimiento ficticio','es',NULL,'Cadena de suministro','Profesional',1),
(4,'DEMO-C04','Gerente de compras ficticio','es',NULL,'Compras de bienes','Gerencia',1),
(5,'DEMO-C05','Procurement Head (Demo)','en','Jefe de compras ficticio','Compras de bienes','Jefatura',1),
(6,'DEMO-C06','Comprador ficticio','es',NULL,'Compras de bienes','Profesional',1),
(7,'DEMO-C07','Gerente de materiales ficticio','es',NULL,'Materiales y almacenes','Gerencia',1),
(8,'DEMO-C08','Jefe de almacenes ficticio','es',NULL,'Materiales y almacenes','Jefatura',1),
(9,'DEMO-C09','Especialista de almacén ficticio','es',NULL,'Materiales y almacenes','Profesional',1),
(10,'DEMO-C10','Analista de materiales ficticio','es',NULL,'Materiales y almacenes','Profesional',1);
INSERT INTO persona (id,codigo,nombre,simulada) VALUES (1,'DEMO-P01','Persona Ficticia Uno',1),(2,'DEMO-P02','Persona Ficticia Dos',1),(3,'DEMO-P03','Persona Ficticia Tres',1),(4,'DEMO-P04','Persona Ficticia Cuatro',1),(5,'DEMO-P05','Persona Ficticia Cinco',1),(6,'DEMO-P06','Persona Ficticia Seis',1),(7,'DEMO-P07','Persona Ficticia Siete',1),(8,'DEMO-P08','Persona Ficticia Ocho',1);
INSERT INTO vinculo(persona_id,organizacion_id,cargo_id) VALUES (1,1,1),(2,1,2),(3,1,3),(4,1,4),(5,1,5),(6,1,6),(7,1,NULL),(8,1,NULL);
INSERT INTO celda_matriz(expediente_id,familia,nivel,aplica,prioridad) VALUES (1,'Cadena de suministro','Gerencia',1,'media'),(1,'Cadena de suministro','Jefatura',1,'media'),(1,'Cadena de suministro','Profesional',1,'baja'),(1,'Compras de bienes','Gerencia',1,'alta'),(1,'Compras de bienes','Jefatura',1,'alta'),(1,'Compras de bienes','Profesional',1,'alta'),(1,'Materiales y almacenes','Gerencia',1,'media'),(1,'Materiales y almacenes','Jefatura',1,'alta'),(1,'Materiales y almacenes','Profesional',1,'media');
INSERT INTO accion(expediente_id,descripcion,responsable,estado) VALUES (1,'Registro','Responsable comercial','pendiente'),(1,'Categoría','Responsable comercial','pendiente'),(1,'Interlocutor','Responsable comercial','pendiente'),(1,'Presentación','Responsable comercial','pendiente'),(1,'Evaluación','Responsable comercial','pendiente'),(1,'Solicitud de cotización','Responsable comercial','pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,organizacion_id,atributo,valor,estado_evidencia,vigencia) VALUES
('ORG-01',1,0,1,1,'operación','Extrae mineral del tajo Ferrobamba','confirmado_por_cliente','vigencia_pendiente'),
('ORG-02',1,0,2,1,'proveedores','Dispone de una sección de registro para proveedores','confirmado_por_cliente','vigencia_pendiente'),
('ORG-03',1,0,3,1,'razón social','Minera Las Bambas S.A.','confirmado_por_cliente','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A01',1,0,5,1,'función simulada','Información ficticia de prueba 1','confirmado_por_cliente','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A02',1,0,6,2,'función simulada','Información ficticia de prueba 2','declarado_por_profesional','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A03',1,0,4,3,'función simulada','Información ficticia de prueba 3','corroborado_fuentes_independientes','historico');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A04',1,0,5,4,'función simulada','Información ficticia de prueba 4','reportado_por_tercero','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A05',1,0,6,5,'función simulada','Información ficticia de prueba 5','sugerido_por_preverix','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A06',1,0,4,6,'función simulada','Información ficticia de prueba 6','pendiente_o_conflicto','historico');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A07',1,0,5,7,'función simulada','Información ficticia de prueba 7','validado_por_usuario','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A08',1,0,6,8,'función simulada','Información ficticia de prueba 8','confirmado_por_cliente','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A09',1,0,4,9,'función simulada','Información ficticia de prueba 9','declarado_por_profesional','historico');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A10',1,0,5,10,'función simulada','Información ficticia de prueba 10','corroborado_fuentes_independientes','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A11',1,0,6,1,'función simulada','Información ficticia de prueba 11','reportado_por_tercero','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A12',1,0,4,2,'función simulada','Información ficticia de prueba 12','sugerido_por_preverix','historico');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A13',1,0,5,3,'función simulada','Información ficticia de prueba 13','pendiente_o_conflicto','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A14',1,0,6,4,'función simulada','Información ficticia de prueba 14','validado_por_usuario','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A15',1,0,4,5,'función simulada','Información ficticia de prueba 15','confirmado_por_cliente','historico');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A16',1,0,5,6,'función simulada','Información ficticia de prueba 16','declarado_por_profesional','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A17',1,0,6,7,'función simulada','Información ficticia de prueba 17','corroborado_fuentes_independientes','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A18',1,0,4,8,'función simulada','Información ficticia de prueba 18','reportado_por_tercero','historico');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A19',1,0,5,1,'función simulada','Información ficticia de prueba 19','sugerido_por_preverix','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A20',1,0,6,2,'función simulada','Información ficticia de prueba 20','pendiente_o_conflicto','vigencia_pendiente');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A21',1,0,4,3,'función simulada','Información ficticia de prueba 21','validado_por_usuario','historico');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,persona_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-A22',1,0,5,4,'función simulada','Información ficticia de prueba 22','confirmado_por_cliente','vigente_con_evidencia');
INSERT INTO afirmacion(cadena_id,version,historico,fuente_id,cargo_id,atributo,valor,estado_evidencia,vigencia) VALUES ('DEMO-H01',1,1,4,1,'alcance ficticio','Versión anterior ficticia','pendiente_o_conflicto','historico'),('DEMO-H01',2,0,4,1,'alcance ficticio','Versión revisada ficticia','sugerido_por_preverix','vigencia_pendiente');
