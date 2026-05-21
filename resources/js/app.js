import "./passkeys.js";
import { bootTheme } from "./theme.js";

document.addEventListener("alpine:init", bootTheme);
document.addEventListener("DOMContentLoaded", bootTheme);
bootTheme();
