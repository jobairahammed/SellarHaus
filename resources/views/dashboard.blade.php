@extends('layouts.admin-navigation')
<x-app-layout>
    @if(Auth::check() && Auth::user()->role === 'admin')
    <div class="min-h-screen flex flex-col items-center p-6">
  <div class="w-full max-w-4xl">
    <!-- Heading -->
    <h1 class="text-3xl text-center font-bold mb-4">SellerHaus Admin Panel</h1>

    <!-- Console interface -->
    <div id="consoleContainer" class="bg-black text-white rounded-lg shadow-lg p-4">
      <div id="console" class="h-96 overflow-y-auto mb-2">
        <p>SellerHaus/root:</p>
      </div>
      <div class="flex">
        <span id="currentPath" class="text-green-500 mr-2">SellerHaus/root:</span>
        <input
          id="commandInput"
          type="text"
          class="flex-1 bg-gray-900 text-white border-none outline-none px-2 py-1"
          placeholder="Enter command..."
          autofocus
        />
      </div>
    </div>

    <!-- SQL Interface (hidden initially) -->
    <div
      id="sqlInterface"
      class="hidden flex flex-col bg-black text-white rounded-lg shadow-lg p-4"
      style="min-height: 400px;"
    >
      <div class="mb-4">
        <h2 id="selectedTable" class="text-xl font-semibold"></h2>
      </div>
      <textarea
        id="sqlInput"
        rows="10"
        class="w-full bg-gray-900 text-white p-2 rounded resize-none font-mono"
        placeholder="Enter your SQL commands here..."
      ></textarea>
      <div class="flex mt-3 gap-4">
        <button
          id="runSqlBtn"
          class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded"
        >
          Run
        </button>
        <button
          id="backToConsoleBtn"
          class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded"
        >
          Back
        </button>
      </div>
      <div
        id="sqlOutput"
        class="mt-4 bg-gray-800 p-3 rounded min-h-[80px] whitespace-pre-wrap"
      ></div>
    </div>
  </div>
  </div>

  <script>
    const consoleElement = document.getElementById("console");
    const commandInput = document.getElementById("commandInput");
    const currentPathElement = document.getElementById("currentPath");
    const consoleContainer = document.getElementById("consoleContainer");

    const sqlInterface = document.getElementById("sqlInterface");
    const selectedTableElem = document.getElementById("selectedTable");
    const sqlInput = document.getElementById("sqlInput");
    const runSqlBtn = document.getElementById("runSqlBtn");
    const backToConsoleBtn = document.getElementById("backToConsoleBtn");
    const sqlOutput = document.getElementById("sqlOutput");

    let currentPath = "SellerHaus/root";

    const paths = {
      SellerHaus: ["FileManager", "Database", "Firebase", "Authenticators", "Protections"],
      FileManager: ["Images", "Documents", "Archives"],
      Database: [
        "cacheHide",
        "cache_locks",
        "failed_jobs",
        "home",
        "jobs",
        "job_batches",
        "migrations",
        "notifications",
        "password_reset_tokens",
        "purchased_tasks",
        "referal_bonus",
        "sessions",
        "tasks",
        "transactions",
        "users",
      ],
      Firebase: ["Configs", "Auth", "Firestore"],
      Authenticators: ["OAuth", "APIKeys"],
      Protections: ["Firewall", "Captcha", "IPBans"],
    };

    function renderOutput(text, isError = false) {
      const output = document.createElement("p");
      output.innerHTML = text;
      if (isError) output.classList.add("error-text");
      consoleElement.appendChild(output);
      consoleElement.scrollTop = consoleElement.scrollHeight;
    }

    function clearConsole() {
      consoleElement.innerHTML = `<p>${currentPath}:</p>`;
    }

    function restartConsole() {
      currentPath = "SellerHaus/root";
      currentPathElement.textContent = "SellerHaus/root:";
      consoleElement.innerHTML = `<p>SellerHaus/root:</p>`;
    }

    function showSqlInterface(tableName) {
      // Hide console
      consoleContainer.classList.add("hidden");

      // Show SQL interface and reset it
      sqlInterface.classList.remove("hidden");
      selectedTableElem.textContent = `Selected Table: ${tableName}`;
      sqlInput.value = "";
      sqlOutput.textContent = "";
      sqlInput.focus();
    }

    function hideSqlInterface() {
      // Hide SQL interface and show console
      sqlInterface.classList.add("hidden");
      consoleContainer.classList.remove("hidden");
      commandInput.focus();
    }

    function handleCommand(command) {
      const pathSegments = currentPath.split("/");

      if (command === "cls") {
        clearConsole();
        return;
      }

      if (command === "restart") {
        restartConsole();
        return;
      }

      // When inside SellerHaus/root
      if (currentPath === "SellerHaus/root") {
        if (command === "cd ..") {
          currentPath = "SellerHaus";
          currentPathElement.textContent = "SellerHaus:";
          renderOutput("SellerHaus:");
        } else {
          renderOutput("Permission Denied! Contact Your Hosting Provider.", true);
        }
        return;
      }

      // When inside SellerHaus directory
      if (currentPath === "SellerHaus") {
        if (command === "ls") {
          renderOutput(paths["SellerHaus"].join(" "));
        } else if (command.startsWith("cd ")) {
          const folder = command.split(" ")[1];
          if (paths["SellerHaus"].includes(folder)) {
            currentPath = `SellerHaus/${folder}`;
            currentPathElement.textContent = `${currentPath}:`;
            renderOutput(`${currentPath}:`);
          } else {
            renderOutput("Directory not found.", true);
          }
        } else if (command === "cd ..") {
          // Going back to root
          currentPath = "SellerHaus/root";
          currentPathElement.textContent = "SellerHaus/root:";
          renderOutput("SellerHaus/root:");
        } else {
          renderOutput("Wrong Command", true);
        }
        return;
      }

      // Handle subdirectories under SellerHaus
      const subDir = pathSegments[1];
      if (paths[subDir]) {
        // Inside Database directory special case for Select command
        if (subDir === "Database" && command.toLowerCase().startsWith("select ")) {
          const tableName = command.split(" ")[1];
          if (paths.Database.includes(tableName)) {
            showSqlInterface(tableName);
          } else {
            renderOutput("Table not found.", true);
          }
          return;
        }

        if (command === "ls") {
          renderOutput(paths[subDir].join(" "));
          return;
        }

        if (command === "cd ..") {
          // Move one directory back
          pathSegments.pop();
          if (pathSegments.length === 1) {
            // If we're back to SellerHaus level
            currentPath = pathSegments[0];
            currentPathElement.textContent = `${currentPath}:`;
            renderOutput(`${currentPath}:`);
          } else if (pathSegments.length === 0) {
            // If somehow empty, reset to root
            currentPath = "SellerHaus/root";
            currentPathElement.textContent = "SellerHaus/root:";
            renderOutput("SellerHaus/root:");
          } else {
            currentPath = pathSegments.join("/");
            currentPathElement.textContent = `${currentPath}:`;
            renderOutput(`${currentPath}:`);
          }
          return;
        }

        if (command.startsWith("cd ")) {
          const folder = command.split(" ")[1];
          if (paths[subDir].includes(folder)) {
            currentPath = `${currentPath}/${folder}`;
            currentPathElement.textContent = `${currentPath}:`;
            renderOutput(`${currentPath}:`);
          } else {
            renderOutput("Directory not found.", true);
          }
          return;
        }

        renderOutput("Wrong Command", true);
        return;
      }

      renderOutput("Wrong Command", true);
    }

    // Handle Enter key in command input
    commandInput.addEventListener("keypress", (event) => {
      if (event.key === "Enter") {
        const command = commandInput.value.trim();
        if (command) {
          renderOutput(`> ${command}`);
          handleCommand(command);
          commandInput.value = "";
        }
      }
    });

    // SQL Interface Buttons
    runSqlBtn.addEventListener("click", () => {
      const sql = sqlInput.value.trim();
      if (!sql) {
        sqlOutput.textContent = "Please enter a SQL command.";
        return;
      }
      // For demo, just echo the command as "executed"
      sqlOutput.textContent = `Executed SQL:\n${sql}`;
      sqlInput.value = "";
      sqlInput.focus();
    });

    backToConsoleBtn.addEventListener("click", () => {
      hideSqlInterface();
      // Focus input box after going back
      commandInput.focus();
    });
  </script>

    <style>
    body {
      background-color: #1a1a1a;
      color: #e5e5e5;
      font-family: monospace;
    }
    .error-text {
      color: #ff4d4d;
    }
  </style>


    @else
      <?php return redirect('/user/profile'); ?>
    @endif
</x-app-layout>