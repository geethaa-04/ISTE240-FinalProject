// for monitoring all .question class items for a custom attribute "answered-correctly"
// also for catching submits and matching to lesson specific tables for 

// const level = "php/";
const validatorUrl = `${level}question-validator.php`;
const completionUrl = `${level}lesson-complete.php`;


document.addEventListener('DOMContentLoaded', () => {
    const questions = Array.from(document.getElementsByClassName("question"));
    let submitted = false;

    function checkAllQuestions() {
        // console.log("checking questions");
        
        if (questions.length === 0) return; // no quesstions in this page
        if (submitted) return;

        const allCorrect = questions.every(q => q.getAttribute('answered-correctly') === "true");
        
        if (allCorrect) {
            submitted = true;
            lessonComplete();
        }
    }

    async function lessonComplete() {
        // get the php to do stuff
        // fetch because php is only serverside
        // console.log("lessons complete client side");
        try {
            await fetch(completionUrl, {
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

// validation of answers
Array.from(document.getElementsByClassName("question-form")).forEach(qgroup => {
    qgroup.addEventListener('submit', (event) => {
        event.preventDefault();

        const questionData = new FormData(event.target, event.submitter);
        
        // console.log([...questionData.entries()]);

        fetch(validatorUrl, {
            method: 'POST',
            body: questionData
        })
        .then(response => response.text())
        .then(text => {
            // console.log("Raw PHP response:", text);
            const data = JSON.parse(text);
            
            data.forEach(correct => {
                const q = document.getElementById("q" + correct);
                if (q) {
                    q.setAttribute('answered-correctly', 'true');
                }
            });
        })
        .catch(error => console.error('Error:', error));
        // .then(response => response.json())
        // .then(data => {
        //     // data contains a list of correct responses
        //     // iterate through the list and update the attributes accordingly
        //     if (!Array.isArray(data)) {
        //         console.error('Unexpected response:', data);
        //         return;
        //     }

        //     console.log(data);

        //     data.forEach(correct => {
        //         const q = document.getElementById("q" + correct);
        //         if (q) {
        //             q.setAttribute('answered-correctly', 'true');
        //         }
        //     });
        // })
        // .catch(error => console.error('Error: ', error));
    });
});