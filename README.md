# apirest-dinamica

API REST en PHP (proyecto para XAMPP)

## Requisitos
- PHP + PDO MySQL
- Composer
- XAMPP (Apache + MySQL)

## Instalación local
1. Coloca el proyecto en tu DocumentRoot. En este repositorio ya está en `C:\xampp_8.0\htdocs\apirest-dinamica`.
2. Instala dependencias:

```powershell
cd C:\xampp_8.0\htdocs\apirest-dinamica
composer install
```

3. Importa la base de datos con `database/SQL/database-1.sql` (usar phpMyAdmin o CLI).
4. Arranca Apache y MySQL desde XAMPP.

## Uso
- Punto de entrada: `index.php`
- Rutas: el primer segmento de la URL se interpreta como la tabla.
- API key de ejemplo (hardcodeada en el código): `c5LTA6WPbMwHhEabYu77nN9cn4VcMj` (mover a variables de entorno en producción).

## Notas de seguridad
- Mueve secretos (apikey y JWT secret) a variables de entorno y añade `.env` a `.gitignore`.
- No subir `vendor/` si prefieres reconstruir con composer en destino.

## Publicar con GitHub Desktop
1. Abre GitHub Desktop.
2. File → Add local repository... → selecciona la carpeta del proyecto.
3. Verás el repositorio local; haz clic en "Publish repository" para subirlo a GitHub (debes estar autenticado).

Alternativa por CLI (si prefieres):
```powershell
git remote add origin https://github.com/TU_USUARIO/apirest-dinamica.git
git branch -M main
git push -u origin main
```
