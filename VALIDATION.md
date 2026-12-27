# EmberMP preview validation

[Server setup](README.md#first-start) · [Build guide](BUILDING.md) · [Releases](https://github.com/RealityRoham/EmberMP/releases)

The checks ran on Linux x86-64, PHP 8.4.16 ZTS, two async workers, local RakNet and a disposable world. No Bedrock client was connected. The PM5 binary lacked ext-webrtc, so NetherNet was unavailable.

## Published files

| Build | Revision | SHA-256 of PocketMine-MP.phar |
| --- | --- | --- |
| 1 | [94c9ef316](https://github.com/RealityRoham/EmberMP/commit/94c9ef316) | `f90713831caa06be67e2add47a464be78e11145cf08f9d60a21467d221f06295` |
| 2 | [972916ff5](https://github.com/RealityRoham/EmberMP/commit/972916ff5) | `3c3b23e08a7c86c8f847200f9d6fa5e4f403ac25a804ec021bb95cbcd2c170b5` |

Both published archives were downloaded and their digests matched the originals. Both started, returned console status and shut down. Local packaging used the locked production dependencies with Composer platform checks bypassed during install. A separate platform check identified ext-webrtc as the only missing requirement.

## What passed

| Check | Observation |
| --- | --- |
| Sky and block light | Open sky measured 15 and a solid block measured 0. Glowstone at the chunk edge lit the neighbouring chunk to 14. Removal returned it to 0. |
| Four circuits | At tick 10 the two wires, straight lamp, repeater lamp, comparator and raised wire read `[15,14,1,1,15,14]`. After removing the sources the same six readings at tick 23 were all zero. |
| Invalid input | The console rejected `reload 0` and `reload abc`. A second command during the countdown was rejected. |
| Repeated reload | The packaged server completed two reloads in one process. The probe logged enable cycles 1, 2 and 3. The 2-second command completed after 2.052 s and the 1-second command after 1.050 s. |
| Pack failure | A missing ZIP caused preflight to abort before plugin shutdown. Restoring the list allowed the next reload to finish. |
| Site | Chromium ran both languages at 320, 390, 768 and 1440 CSS pixels without horizontal overflow. Copying the reload command returned the expected text. |

## Lighting microbenchmark

Run `php tests/ember/light.php` with a PM5 runtime after installing dependencies. Each run times 11 glowstone placement and removal cycles at the boundary between two chunks. The script reports the median in milliseconds. Five alternating runs on the same host gave these results.

| LightUpdate implementation | Run medians (ms) | Median (ms) |
| --- | --- | --- |
| Restored engine before pruning | 14.668, 13.447, 13.504, 13.352, 13.314 | 13.447 |
| Pruned propagation | 13.277, 13.082, 12.533, 13.431, 12.993 | 13.082 |

The median fell by 2.7% in this small test, with overlapping timings. The baseline uses the restored lighting engine. The original fork returned a constant 15, so enabling actual lighting adds work. These measurements do not establish multiplayer TPS or overall speedup.

To run the previous implementation with the same fixture on Linux, extract the earlier class to a temporary file and prepend it to PHP.

```bash
base=$(mktemp)
git show ff6be1990:src/world/light/LightUpdate.php > "$base"
php -dauto_prepend_file="$base" tests/ember/light.php
rm "$base"
```

## Repeating the server test

> [!CAUTION]
> The probe replaces blocks near spawn at heights 109 through 111. Use a new disposable server directory.

1. Copy [CircuitProbe.php](tests/ember/CircuitProbe.php) to the test server's plugins folder. Start Preview 2. Wait for two PASS lines.
2. Enter `reload 2` and immediately enter `reload 1`. Check the duplicate rejection. After completion, run `reload 1` again. Check three total enable cycles.
3. Save a copy of `resource_packs/resource_packs.yml`. Set `resource_stack: [missing.zip]` while running, then enter `reload 1`. Confirm that the error precedes any plugin shutdown. Restore the file and retry.
4. Stop the test server. Keep this probe out of real worlds.

## Remaining checks

Real Bedrock sessions, multiplayer load, large plugin sets, plugin-specific shutdown behaviour, resource transfers on client reconnect, NetherNet and the complete upstream test matrix remain unverified. Back up data before trying either preview.
