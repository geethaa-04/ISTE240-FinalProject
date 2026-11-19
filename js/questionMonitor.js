// for monitoring all .question class items for a custom attribute "answered-correctly"

document.addEventListener('DOMContentLoaded', () => {
    const questions = Array.from(document.getElementsByClassName("question"));
    let submitted = false;

    function checkAllQuestions() {
        if (questions.length === 0) return; // no quesstions in this page
        if (submitted) return;

        const allCorrect = questions.every(q => {
            q.getAttribute('answered-correctly') === "true"
        });
        
        if (allCorrect) {
            submitted = true;
            lessonComplete();
        }
    }

    async function lessonComplete() {
        // get the php to do stuff
        // fetch because php is only serverside
        try {
            await fetch('./php/lesson-complete.php', {
                method: 'POST'
            });
        } catch (error) {
            console.error('Error triggering PHP', error);
        }
    }

    const observer = new MutationObserver(checkAllQuestions);
    questions.forEach(q => {
        observer.observe(q, {
            attributes: true,
            attributeFilter: ['answered-correctly']
        }); // checking all questions for attributes, filtered for attribute 'answered-correctly'
    });

});