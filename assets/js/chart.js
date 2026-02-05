// This would be used for displaying conflict statistics in charts
jQuery(document).ready(function ($) {
  // Initialize conflict statistics chart
  if ($("#wcr-conflicts-chart").length) {
    initConflictChart();
  }

  function initConflictChart() {
    const ctx = document.getElementById("wcr-conflicts-chart").getContext("2d");

    // Example data - would be replaced with actual data
    const data = {
      labels: [
        "Function Conflicts",
        "Class Conflicts",
        "CSS Conflicts",
        "JS Conflicts",
        "Hook Conflicts",
      ],
      datasets: [
        {
          label: "Conflict Types",
          data: [12, 19, 3, 5, 2],
          backgroundColor: [
            "rgba(255, 99, 132, 0.2)",
            "rgba(54, 162, 235, 0.2)",
            "rgba(255, 206, 86, 0.2)",
            "rgba(75, 192, 192, 0.2)",
            "rgba(153, 102, 255, 0.2)",
          ],
          borderColor: [
            "rgba(255, 99, 132, 1)",
            "rgba(54, 162, 235, 1)",
            "rgba(255, 206, 86, 1)",
            "rgba(75, 192, 192, 1)",
            "rgba(153, 102, 255, 1)",
          ],
          borderWidth: 1,
        },
      ],
    };

    const config = {
      type: "bar",
      data: data,
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: "top",
          },
          title: {
            display: true,
            text: "Conflict Type Distribution",
          },
        },
        scales: {
          y: {
            beginAtZero: true,
          },
        },
      },
    };

    new Chart(ctx, config);
  }
});
