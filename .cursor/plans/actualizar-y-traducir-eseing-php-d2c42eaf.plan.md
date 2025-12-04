<!-- d2c42eaf-4efa-46de-a10a-8ae76d5a78ed a854e08a-aba5-4194-8660-471098cbfd31 -->
# Plan: Actualizar ESEING.php con la version vigente de ESE.php

## Objetivo

Dejar ESEING.php al dia con todo lo que tiene ESE.php (produccion), entregando el PDF en ingles y usando Traductor para cadenas dinamicas.

## Enfoque recomendado

- Tomar `SA/ESE.php` como unica fuente de verdad para logica y maquetado.
- Mantener el nombre de clase `ESEINGE` y el constructor `( "P", "pt", "Letter" )` que usa `FormatoIngController`.
- Heredar FPDF igual que `ESE.php` y mantener rutas de fuentes/imagenes identicas.
- No reintroducir FPDI ni mc_table3/traits del viejo ESEING; usar `ESEING (1).php` solo como referencia de frases en ingles (no de estructura).

## Pasos

1) Preparar base y respaldo

- Confirmar `SA/ESE.php` como version vigente.
- Guardar `ESEING (1).php` como referencia (mover a `helpers/FormatosSA/ESEING.legacy.php` o similar, sin usar en runtime).

2) Copiar y alinear la base

- Copiar `SA/ESE.php` a `helpers/FormatosSA/ESEING.php`.
- Ajustar requires a FPDF y mantener rutas de fonts/imagenes iguales a ESE (sin FPDI ni mc_table3).
- Renombrar la clase a `ESEINGE` y mantener el constructor `( "P", "pt", "Letter" )`.

3) Checklist de paridad (Parity Diff Drill)

- Listar secciones/metodos de `ESE.php` (portada, headers/footers, secciones de datos, tablas, firmas).
- Marcar en `ESEING.php` cada seccion como copiada/pending para asegurar paridad de logica/propiedades/layout.

4) Guardrails de traduccion

- Texto fijo: traducir directo a ingles.
- Texto dinamico: envolver con `Traductor::traducirIngles(...)` cuando aplique; mantener `utf8_encode` si ya se usa en ESE.
- No traducir: nombres propios, direcciones, razones sociales, nombres de empresas/puestos si son propios.
- Ejemplos: "Direccion" -> "Address" (solo etiqueta); `$ubicacion->Calle` se deja tal cual; "Estado civil" -> "Marital status"; `$candidato->Empresa` sin traducir el valor.

5) Ajustes de compatibilidad

- Ajustar anchos/fuentes solo si algun texto en ingles se desborda; cambios minimos para conservar layout.

6) Validacion rapida

- `php -l helpers/FormatosSA/ESEING.php`.
- Probar generacion via `FormatoIngController::ese()` manualmente para confirmar layout, fuentes e imagenes.

## Notas

- `helpers/FormatosSA` esta vacio, asi que el nuevo archivo debe quedar alli.
- `FormatoIngController.php` ya hace require de `helpers/FormatosSA/ESEING.php` y espera la clase `ESEINGE`; no modificar la firma del constructor.