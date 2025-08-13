<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Item Search</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .search-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        #searchInput {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        #searchButton {
            padding: 12px 24px;
            background-color: #4285f4;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        #searchButton:hover {
            background-color: #3367d6;
        }
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
            font-size: 18px;
        }
        .results-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .exercise-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .exercise-card:hover {
            transform: translateY(-5px);
        }
        .exercise-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .exercise-info {
            padding: 15px;
        }
        .exercise-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        .exercise-meta {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .no-results {
            text-align: center;
            padding: 40px;
            font-size: 18px;
            color: #666;
            grid-column: 1 / -1;
        }
        .error-message {
            color: #d32f2f;
            text-align: center;
            padding: 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="search-container">
        <h1>Training Item Search</h1>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Enter exercise name (e.g. Single-Leg Dumbbell Hip Thrust)" value="Single-Leg Dumbbell Hip Thrust">
            <button id="searchButton">Search</button>
        </div>
        <div id="loading" class="loading">Searching... Please wait</div>
        <div id="error" class="error-message" style="display: none;"></div>
    </div>
    
    <div id="results" class="results-container">
        <div class="no-results">Enter a search term to find training items</div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchButton = document.getElementById('searchButton');
            const resultsContainer = document.getElementById('results');
            const loadingElement = document.getElementById('loading');
            const errorElement = document.getElementById('error');

            // Search immediately when page loads
            setTimeout(() => {
                performSearch();
            }, 500);

            // Search when button is clicked or Enter is pressed
            searchButton.addEventListener('click', performSearch);
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') performSearch();
            });

            async function performSearch() {
                const searchTerm = searchInput.value.trim();
                
                if (!searchTerm) {
                    showError('Please enter a search term');
                    return;
                }

                // Clear previous results and errors
                resultsContainer.innerHTML = '';
                errorElement.style.display = 'none';
                
                // Show loading indicator
                loadingElement.style.display = 'block';

                try {
                    // Use CORS proxy to bypass restrictions
                    const proxyUrl = 'https://cors-anywhere.herokuapp.com/';
                    const targetUrl = `https://fitnessprogramer.com/exercises/?s=${encodeURIComponent(searchTerm)}`;
                    
                    const response = await fetch(proxyUrl + targetUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const html = await response.text();
                    
                    // Parse the HTML to extract exercise data
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Find all exercise articles in the page
                    const exerciseArticles = doc.querySelectorAll('article.entry');
                    
                    if (exerciseArticles.length === 0) {
                        showNoResults('No exercises found matching your search');
                        return;
                    }

                    // Display the found exercises
                    exerciseArticles.forEach(article => {
                        const exerciseCard = createExerciseCard(article);
                        resultsContainer.appendChild(exerciseCard);
                    });

                } catch (error) {
                    console.error('Error:', error);
                    showError('Failed to fetch exercises. Please try again later.');
                } finally {
                    loadingElement.style.display = 'none';
                }
            }

            function createExerciseCard(article) {
                const card = document.createElement('div');
                card.className = 'exercise-card';
                
                // Extract exercise data from the article element
                const titleElement = article.querySelector('h2.title a');
                const name = titleElement ? titleElement.textContent.trim() : 'Unknown Exercise';
                const link = titleElement ? titleElement.href : '#';
                
                const imageElement = article.querySelector('.thumbnails img');
                const imageUrl = imageElement ? imageElement.src : '';
                
                const equipmentElement = article.querySelector('.exercise_meta.equipment');
                const equipment = equipmentElement ? equipmentElement.textContent.replace('Equipment:', '').trim() : '';
                
                const musclesElement = article.querySelector('.exercise_meta.primary_muscles');
                const muscles = musclesElement ? musclesElement.textContent.replace('Primary Muscles:', '').trim() : '';
                
                card.innerHTML = `
                    <a href="${link}" target="_blank">
                        <img src="${imageUrl}" alt="${name}" class="exercise-image" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                    </a>
                    <div class="exercise-info">
                        <div class="exercise-name">${name}</div>
                        ${equipment ? `<div class="exercise-meta"><strong>Equipment:</strong> ${equipment}</div>` : ''}
                        ${muscles ? `<div class="exercise-meta"><strong>Primary Muscles:</strong> ${muscles}</div>` : ''}
                    </div>
                `;
                
                return card;
            }

            function showNoResults(message) {
                resultsContainer.innerHTML = `
                    <div class="no-results">
                        <div>${message}</div>
                    </div>
                `;
            }

            function showError(message) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            }
        });
    </script>
</body>
</html>