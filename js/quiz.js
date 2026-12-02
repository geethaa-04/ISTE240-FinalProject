/* quiz.js: Cub Quest quiz pages 
 *
 
  -each quiz page has a hidden list of questions in plain HTML
      (the <ol class="quiz-bank">). This script reads that list.
     -renderQuestion() puts the current question into the quiz form.
  When the user clicks Check answer, compare their choice to
     the correct answer, update the streak, and show feedback.
  "Next question" moves on. After the last question, we show results.

 
 Answers are shuffled each time a question appears.
 */
(function () {
  "use strict";

  
  var bank = document.querySelector(".quiz-bank");
  if (!bank) { return; } // not a quiz page, so do nothing

  var questions = readQuestions(bank);
  if (!questions) { return; } // a problem was reported in the console


  // if something is missing, say exactly what in the browser console.
  function readQuestions(bankElement) {
    var items = bankElement.querySelectorAll(".quiz-item");
    var list = [];

    if (items.length === 0) {
      console.error("quiz.js: no .quiz-item questions found in the quiz bank.");
      return null;
    }

    for (var n = 0; n < items.length; n++) {
      var where = "quiz.js: question " + (n + 1) + " ";
      var questionEl = items[n].querySelector(".item-question");
      var explanationEl = items[n].querySelector(".item-explanation");
      var optionEls = items[n].querySelectorAll(".item-options li");

      if (!questionEl) { console.error(where + "has no .item-question."); return null; }
      if (!explanationEl) { console.error(where + "has no .item-explanation."); return null; }
      if (optionEls.length !== 4) {
        console.error(where + "needs exactly 4 answers, but has " + optionEls.length + ".");
        return null;
      }

      var optionsHTML = [];
      var correctIndex = -1;
      var correctCount = 0;
      for (var j = 0; j < optionEls.length; j++) {
        optionsHTML.push(optionEls[j].innerHTML.trim());
        if (optionEls[j].hasAttribute("data-correct")) {
          correctIndex = j;
          correctCount++;
        }
      }
      if (correctCount !== 1) {
        console.error(where + "needs exactly 1 answer marked data-correct, but has " + correctCount + ".");
        return null;
      }

      list.push({
        questionHTML: questionEl.innerHTML.trim(),
        optionsHTML: optionsHTML,
        correct: correctIndex,
        explanationHTML: explanationEl.innerHTML.trim(),
        shuffle: items[n].getAttribute("data-shuffle") !== "false"
      });
    }
    return list;
  }

  var LETTERS = ["a", "b", "c", "d"]; // matches the radio button values in the HTML

  // find the elements on the page
  var form = document.getElementById("quiz-form");
  if (!form) { return; }

  var legend = form.querySelector(".quiz-question");
  var labels = form.querySelectorAll(".quiz-option");
  var radios = form.querySelectorAll('input[name="answer"]');
  var submitButton = form.querySelector(".submit-answer");

  var progressBox = document.querySelector(".quiz-progress");
  var progressLabel = document.getElementById("progress-label");
  var progressBar = progressBox.querySelector("progress");
  var streakCount = document.getElementById("streak-count");

  var feedback = document.querySelector(".quiz-feedback");
  var resultText = feedback.querySelector(".quiz-result");
  var explanationText = feedback.querySelector(".quiz-explanation");
  var nextButton = feedback.querySelector(".next-question");

  var results = document.querySelector(".quiz-results");
  var resultsTitle = results.querySelector(".quiz-results-title");
  var scoreText = results.querySelector(".quiz-score");
  var bestStreakText = results.querySelector(".quiz-best-streak");
  var retryButton = results.querySelector(".retry-quiz");

  var questionCount = 0;// number of questions (used for marking quiz as complete)

  // quiz state
  var current = 0;      // index of the question on screen
  var score = 0;        // total correct answers
  var streak = 0;       // correct answers in a row right now
  var bestStreak = 0;   // longest streak this run
  var answered = false; // has the current question been checked yet?

  // need to randomly reorder an array in place 
  function shuffle(list) {
    for (var i = list.length - 1; i > 0; i--) {
      var j = Math.floor(Math.random() * (i + 1));
      var temp = list[i];
      list[i] = list[j];
      list[j] = temp;
    }
  }

  // show the question at position "current"
  function renderQuestion() {
    var q = questions[current];
    answered = false;

    legend.innerHTML = q.questionHTML;

    // put the answers in a random order
    // 
    var order = [0, 1, 2, 3];
    if (q.shuffle) { shuffle(order); }
    var correctLetter = "";

    for (var i = 0; i < labels.length; i++) {
      var optionIndex = order[i]; // which original answer goes in slot i
      labels[i].querySelector("span").innerHTML = q.optionsHTML[optionIndex];
      radios[i].checked = false;
      radios[i].disabled = false;
      labels[i].classList.remove("is-correct", "is-incorrect");
      if (optionIndex === q.correct) { correctLetter = LETTERS[i]; }
    }

    form.dataset.correct = correctLetter;

    submitButton.hidden = false;
    feedback.hidden = true;

    progressLabel.textContent = "Question " + (current + 1) + " of " + questions.length;
    questionCount = progressBar.max = questions.length;
    progressBar.value = current + 1;

    nextButton.textContent = (current === questions.length - 1) ? "See results" : "Next question";
  }

  function updateStreak() {
    streakCount.textContent = streak;
  }

  // move keyboard focus to the question so screen readers read the new one
  function focusQuestion() {
    legend.setAttribute("tabindex", "-1");
    legend.focus();
  }

  //  check answer 
  form.addEventListener("submit", function (event) {
    event.preventDefault(); // stop the page from reloading
    if (answered) { return; }

    var chosen = form.querySelector('input[name="answer"]:checked');
    if (!chosen) { return; }

    answered = true;
    var correctValue = form.dataset.correct;
    var isRight = (chosen.value === correctValue);

    if (isRight) {
      score++;
      streak++;
      if (streak > bestStreak) { bestStreak = streak; }
    } else {
      streak = 0;
    }
    updateStreak();

    // mark the right answer, and the user's pick if it was wrong
    var correctText = "";
    for (var i = 0; i < radios.length; i++) {
      radios[i].disabled = true;
      if (radios[i].value === correctValue) {
        labels[i].classList.add("is-correct");
        correctText = labels[i].textContent.trim();
      } else if (radios[i] === chosen) {
        labels[i].classList.add("is-incorrect");
      }
    }

    if (isRight) {
      resultText.textContent = "Correct!";
    } else {
      resultText.textContent = "Not quite. The correct answer is: " + correctText;
    }
    explanationText.innerHTML = questions[current].explanationHTML;

    submitButton.hidden = true;
    feedback.hidden = false;
    nextButton.focus();
  });

  //next question /results 
  nextButton.addEventListener("click", function () {
    current++;
    if (current < questions.length) {
      renderQuestion();
      focusQuestion();
    } else {
      showResults();
    }
  });

  function showResults() {
    form.hidden = true;
    feedback.hidden = true;
    progressBox.hidden = true;

    scoreText.textContent = "You got " + score + " of " + questions.length + " correct.";
    bestStreakText.textContent = "Best streak: " + bestStreak + " in a row.";

    results.hidden = false;
    resultsTitle.focus();
  }

  // Try again 
  retryButton.addEventListener("click", function () {
    current = 0;
    score = 0;
    streak = 0;
    bestStreak = 0;
    updateStreak();

    results.hidden = true;
    form.hidden = false;
    progressBox.hidden = false;

    renderQuestion();
    focusQuestion();
  });

  // for checking completion
  Array.from(document.getElementsByClassName("mark-complete")).forEach(button => {
    button.addEventListener('click', function(event) {
      this.value = score;
      // console.log(score, " || ", questionCount);
      if (score != questionCount) {
        event.preventDefault();
        alert("Not all answers were answered correctly! Please try the quiz again.");
      }
    }, { capture: true });
  });

  //Start 
  updateStreak();
  renderQuestion();
})();