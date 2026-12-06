package app.prestaedit.alys.battery

import android.content.ComponentName
import android.content.Intent
import android.net.Uri
import android.os.Build
import android.os.Handler
import android.os.Looper
import android.os.PowerManager
import android.provider.Settings
import androidx.fragment.app.FragmentActivity
import com.nativephp.mobile.bridge.BridgeFunction

object BatteryFunctions {

    class RequestUnrestricted(private val activity: FragmentActivity) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            val pm = activity.getSystemService(android.content.Context.POWER_SERVICE) as PowerManager
            if (pm.isIgnoringBatteryOptimizations(activity.packageName)) {
                return mapOf("status" to "already_unrestricted")
            }

            Handler(Looper.getMainLooper()).post {
                val intent = Intent(Settings.ACTION_REQUEST_IGNORE_BATTERY_OPTIMIZATIONS).apply {
                    data = Uri.parse("package:${activity.packageName}")
                }
                activity.startActivity(intent)
            }

            return mapOf("status" to "requested")
        }
    }

    class CheckStatus(private val activity: FragmentActivity) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            val pm = activity.getSystemService(android.content.Context.POWER_SERVICE) as PowerManager
            return mapOf(
                "unrestricted" to pm.isIgnoringBatteryOptimizations(activity.packageName),
                "manufacturer" to (Build.MANUFACTURER ?: "").lowercase(),
            )
        }
    }

    /**
     * Ouvre l'écran constructeur qui bloque les alarmes quand l'app est fermée
     * (Xiaomi, Oppo/OnePlus/Realme…) : démarrage automatique ou économiseur de
     * batterie propre à l'app. Ces écrans n'ont pas d'API officielle : on essaie
     * les composants connus, puis on retombe sur la fiche de l'app.
     *
     * Paramètre "target" : "autostart" | "battery".
     */
    class OpenVendorSettings(private val activity: FragmentActivity) : BridgeFunction {
        override fun execute(parameters: Map<String, Any>): Map<String, Any> {
            val target = parameters["target"] as? String ?: "autostart"
            val pkg = activity.packageName
            val label = activity.applicationInfo.loadLabel(activity.packageManager).toString()

            val candidates = mutableListOf<Intent>()
            if (target == "battery") {
                candidates += Intent("miui.intent.action.HIDDEN_APPS_CONFIG_ACTIVITY").apply {
                    component = ComponentName("com.miui.powerkeeper", "com.miui.powerkeeper.ui.HiddenAppsConfigActivity")
                    putExtra("package_name", pkg)
                    putExtra("package_label", label)
                }
            } else {
                candidates += component("com.miui.securitycenter", "com.miui.permcenter.autostart.AutoStartManagementActivity")
                candidates += component("com.coloros.safecenter", "com.coloros.safecenter.permission.startup.StartupAppListActivity")
                candidates += component("com.coloros.safecenter", "com.coloros.safecenter.startupapp.StartupAppListActivity")
                candidates += component("com.oppo.safe", "com.oppo.safe.permission.startup.StartupAppListActivity")
                candidates += component("com.huawei.systemmanager", "com.huawei.systemmanager.startupmgr.ui.StartupNormalAppListActivity")
            }
            // Repli universel : la fiche de l'app (Batterie, Autorisations…).
            candidates += Intent(Settings.ACTION_APPLICATION_DETAILS_SETTINGS).apply {
                data = Uri.parse("package:$pkg")
            }

            Handler(Looper.getMainLooper()).post {
                for (intent in candidates) {
                    try {
                        intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK)
                        activity.startActivity(intent)
                        return@post
                    } catch (e: Exception) {
                        // Composant absent ou protégé sur ce constructeur : suivant.
                    }
                }
            }

            return mapOf("status" to "requested")
        }

        private fun component(pkg: String, cls: String): Intent =
            Intent().apply { component = ComponentName(pkg, cls) }
    }
}
