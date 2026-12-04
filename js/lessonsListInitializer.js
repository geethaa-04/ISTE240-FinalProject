// for ensuring completed lessons are greyed out and whatnot

document.addEventListener('DOMContentLoaded', () => {
    function fauxUpdate() { // simulate a completion until a page reload can actually fetch it from the database
        const lesson = document.getElementById("l" + currentLesson);
        console.log("hit", lesson, currentLesson);
        if (lesson) {
            lesson.setAttribute('completed', 'true');
                if (currentLesson.substring(2) == "99") {
                    topic = document.getElementById(currentLesson.substring(0, 2) + "00");
                    topic.setAttribute('completed', true);
                }
        }
    }

    function updateLessons() {
        completedLessons.forEach(lessonID => {
            const lesson = document.getElementById(lessonID);
            if (lesson) {
                lesson.setAttribute('completed', 'true');
                if (lessonID.substring(2) == "99") {
                    topic = document.getElementById(lessonID.substring(0, 2) + "00");
                    topic.setAttribute('completed', true);
                }
            }
        });
    }

    updateLessons();
    const observer = new MutationObserver(fauxUpdate);
    const lessonMarkedCompleteButton = Array.from(document.getElementsByClassName("question"));
    lessonMarkedCompleteButton.forEach(b => { // for each loop though there only is one in the end lmao
        observer.observe(b, {
            attributes: true,
            attributeFilter: ['answered-correctly']
        }); // checking all questions for attributes, filtered for attribute 'answered-correctly'
    });
    
    console.log(lessonMarkedCompleteButton);
});