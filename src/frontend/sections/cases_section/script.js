$(document).ready(function () {

    const $projectModal = $('#projectModal');

    
    $(".cases_call_modal_button").click(function() {
        const projectId =  $(this).attr('project-id')

        // set content for the modal 
        
        $.ajax({
            type: 'GET',
            url: `/backend/api/get_appart_data.php?id=${projectId}`,
            success: function (response) {                
                setModalContent(JSON.parse(response))

                openModal()

            },
            // error: function (response) {
            // },
            // complete: function () {
            // }
        })

    })


    function setModalContent(content) {

        setContent('projectName', content.title);
        setContent('projectDescription', content.description);

        multiplyItemsAndFill('#projectDescriptionItem', content.briefs.length, function ($item, index) {
            const $h3 = $item.find('h3')
            const $value = $item.find('p')

            setContent($h3, content.briefs[index].title)
            setContent($value, content.briefs[index].value)
        })

        multiplyItemsAndFill('#projectExteriorItem', content.exterior.length, function ($item, index) {
            const $img = $item.find('img')

            setImage($img, content.exterior[index].imageLink)
        })

        multiplyItemsAndFill('#projectInteriorItem', content.exterior.length, function ($item, index) {
            const $img = $item.find('img')

            setImage($img, content.exterior[index].imageLink)
        })

        multiplyItemsAndFill('#projectPropertyItem', content.properties.length, function ($item, index) {
            const $img = $item.find('img')
            const $title = $item.find('.project_modal_property__title')
            const $value = $item.find('.project_modal_property__value')

            setImage($img, content.properties[index].imageLink, content.properties[index].header)
            setContent($title, content.properties[index].header)
            setContent($value, content.properties[index].value)
        })

        multiplyItemsAndFill('#projectContentItem', content.content.length, function ($item, index) {
            const $img = $item.find('img')
            const $title = $item.find('.project_modal_content__title')
            const $body = $item.find('.project_modal_content__body__wrapper')

            setImage($img, content.content[index].imageLink, content.content[index].title)
            setContent($title, content.content[index].title)
            setContent($body, content.content[index].body)
        })

        const maleSrc = "";
        const femaleSrc = "";

        multiplyItemsAndFill('#projectComment', 1, function ($item, index) {
            const $img = $item.find(".project_modal_comment_info__wrapper img")
            const $name = $item.find('.project_modal_comment_info__wrapper h3')
            const $info = $item.find('.project_modal_comment_info__wrapper p')
            const $feedback = $item.find('project_modal_comment_comment__wrapper p')

            setImage($img, content.review.isMale ? maleSrc : femaleSrc, content.review.name)
            setContent($name, content.review.name)
            setContent($info, `${content.review.age}, ${content.review.placement}`)
            setContent($feedback, content.review.feedback)
        })


    }

    function openModal() {
        $projectModal.modal('show')
    }


    function setContent(itemName, content) {
        if (!(itemName instanceof String)) {
            itemName = $projectModal.find(itemName)
        }
        itemName.html(content)
    }

    function setImage(itemName, src, alt) {
        if (!(itemName instanceof String)) {
            itemName = $projectModal.find(itemName)
        }
        itemName.attr('src', src).attr('alt', alt)
    }

    function multiplyItemsAndFill(itemName, count, lambda) {
        const $baseElement = $projectModal.find(itemName)
        const $parentElement = $baseElement.parent()

        for (let i = 0; i < count; i++) {
            // copy element
            $currentElement = $baseElement.clone()
            $currentElement.appendTo($parentElement)
            
            lambda($currentElement, i)
        }
        
        $baseElement.remove()
    }

})
