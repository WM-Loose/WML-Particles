# Changelog – WML Particles

## Version 2.0.0 – 2026-12-15

**Improved uninstall cleanup**
- During package uninstall, the package installer script additionally removes the two WML Particles media directories:
  - `media/plg_system_wmparticlessection`
  - `media/mod_wmparticles`
- Cleanup is limited to these two directories belonging specifically to WML Particles.
- No other Joomla files, media directories or extensions are deleted by this additional cleanup.
- Joomla itself continues to handle removal of the installed extensions.

**Preserved unchanged**
- All functionality, settings and existing behavior of the module and plugin from version 1.1.2.
- No changes to particle rendering or user interaction.

**Version and system information**
- Package, module and system plugin use version number 2.0.0.
- Requirements: Joomla 5 and 6, PHP 8.1.

## Version 1.1.2
- Previous stable version and unchanged functional basis for 2.0.0.
