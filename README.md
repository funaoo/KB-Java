# JavaKB

Custom knockback plugin for PocketMine-MP 5 that replicates the Minecraft Java Edition knockback system.

## What does it do?

This plugin modifies your Bedrock server's knockback to feel exactly like Java Edition. By default, Bedrock has softer and less vertical knockback, this plugin adjusts it to be more aggressive and faithful to the Java experience.

## Features

- Real-time configurable knockback
- Default values identical to Java Edition
- Simple command system to adjust horizontal and vertical
- Option to enable/disable without restarting the server
- Persistent configuration that saves automatically

## Installation

1. Download the plugin
2. Place the `JavaKB` folder in `plugins/`
3. Restart the server
4. Done, Java knockback is now active

## Commands
```
/kb set <horizontal> <vertical>  - Adjust knockback values
/kb reset                        - Return to Java values (0.4/0.4)
/kb toggle                       - Enable or disable custom knockback
```

**Examples:**
```
/kb set 0.5 0.5    - Stronger knockback
/kb set 0.3 0.3    - Softer knockback
/kb reset          - Original Java values
```

## Permissions

- `javakb.command` - Access to all commands (default: OP)

## Configuration

The `config.yml` file is generated automatically:
```yaml
knockback:
  horizontal: 0.3
  vertical: 0.4
  enabled: true
```

You can edit it manually or use in-game commands.

## Recommended Values

- **Java Vanilla:** 0.3 horizontal / 0.4 vertical (default)
- **Competitive PvP:** 0.45 horizontal / 0.42 vertical
- **Bedrock Original:** 0.35 horizontal / 0.36 vertical

## Requirements

- PocketMine-MP 5.0.0 or higher
- PHP 8.1+

## Support

If you find any bugs or have suggestions, open an issue on GitHub.

---

Developed for servers seeking the authentic Java Edition experience on Bedrock.